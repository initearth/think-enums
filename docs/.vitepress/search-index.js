import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const defaultDocsDir = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')

export function unquote(value = '') {
  return value.replace(/^['"]|['"]$/g, '').trim()
}

export function stripFrontmatter(raw = '') {
  return String(raw).replace(/^---\r?\n[\s\S]*?\r?\n---(\r?\n|$)/, '')
}

export function normalizeMarkdownText(raw = '') {
  return stripFrontmatter(raw)
    .replace(/```[\s\S]*?```/g, ' ')
    .replace(/~~~[\s\S]*?~~~/g, ' ')
    .replace(/!\[([^\]]*)\]\([^)]*\)/g, '$1')
    .replace(/\[([^\]]+)\]\([^)]*\)/g, '$1')
    .replace(/^\s{0,3}#{1,6}\s+/gm, '')
    .replace(/`([^`]*)`/g, '$1')
    .replace(/<[^>]+>/g, ' ')
    .replace(/[*_>]/g, '')
    .replace(/\s+/g, ' ')
    .trim()
}

export function slugifyHeading(value = '') {
  const slug = String(value)
    .toLowerCase()
    .replace(/[\s~`!@#$%^&*()+\-_=[\]{}|\\;:'",.<>/?，。！？：；、“”‘’（）《》〈〉【】]+/g, '-')
    .replace(/^-+|-+$/g, '')
  return /^\d/.test(slug) ? `_${slug}` : slug
}

function createSlugger() {
  const seen = new Map()
  return (text) => {
    const base = slugifyHeading(text)
    const count = seen.get(base) ?? 0
    seen.set(base, count + 1)
    return count ? `${base}-${count}` : base
  }
}

function cleanHeading(value = '') {
  return String(value)
    .replace(/`([^`]*)`/g, '$1')
    .replace(/\[([^\]]+)\]\([^)]*\)/g, '$1')
    .replace(/[*_]/g, '')
    .replace(/\s*#+\s*$/, '')
    .trim()
}

export function markdownPathToLink(filePath, rootDir = defaultDocsDir) {
  const relative = path.relative(rootDir, filePath).replace(/\\/g, '/').replace(/\.md$/i, '')
  if (relative === 'index' || /README$/i.test(relative)) return '/'
  if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`
  return `/${relative}`
}

export function extractMarkdownTitle(raw = '', link = '') {
  const source = stripFrontmatter(raw)
  const heading = source.match(/^\s*#\s+(.+?)\s*$/m)
  if (heading) return cleanHeading(heading[1])
  const metaTitle = raw.match(/^title:\s*(.+?)\s*$/m)
  if (metaTitle) return unquote(metaTitle[1])
  const heroName = raw.match(/^hero:[\s\S]*?^\s{2}name:\s*(.+?)\s*$/m)
  return heroName ? unquote(heroName[1]) : link
}

export function extractFrontmatterSummary(raw = '') {
  const frontmatter = raw.match(/^---\r?\n([\s\S]*?)\r?\n---(?:\r?\n|$)/)?.[1] ?? ''
  return frontmatter
    .split(/\r?\n/)
    .map((line) => line.match(/^\s*(?:text|tagline|details|description):\s*(.+?)\s*$/)?.[1])
    .filter(Boolean)
    .map(unquote)
    .join(' ')
}

function splitSections(raw = '') {
  const lines = stripFrontmatter(raw).split(/\r?\n/)
  const intro = []
  const sections = []
  let current = null
  let inFence = false

  lines.forEach((line) => {
    if (/^\s*(```|~~~)/.test(line)) inFence = !inFence
    const match = inFence ? null : line.match(/^\s{0,3}#{2,3}\s+(.+?)\s*$/)
    if (match) {
      if (current) sections.push(current)
      current = { title: cleanHeading(match[1]), body: [] }
      return
    }
    if (current) current.body.push(line)
    else intro.push(line)
  })
  if (current) sections.push(current)

  return { intro: intro.join('\n'), sections }
}

export function buildSearchEntries(documents = [], rootDir = defaultDocsDir) {
  return documents
    .flatMap(({ filePath, raw }) => {
      if (/README\.md$/i.test(filePath)) return []

      const link = markdownPathToLink(filePath, rootDir)
      const title = extractMarkdownTitle(raw, link)
      const { intro, sections } = splitSections(raw)
      const slugger = createSlugger()
      const entries = []

      const introSummary = normalizeMarkdownText(intro) || extractFrontmatterSummary(raw)
      if (title && link && introSummary) {
        entries.push({ text: title, link, summary: introSummary.slice(0, 420) })
      }

      sections.forEach((section) => {
        const anchor = slugger(section.title)
        const summary = normalizeMarkdownText(section.body.join('\n')).slice(0, 360)
        if (!section.title || !summary) return
        entries.push({
          text: `${title} · ${section.title}`,
          link: `${link}#${anchor}`,
          summary,
        })
      })

      return entries
    })
    .filter((item) => item.text && item.link && item.summary)
    .sort((a, b) => a.link.localeCompare(b.link, 'zh-CN'))
}

function listMarkdownFiles(dir) {
  return fs.readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
    if (entry.name.startsWith('.') || entry.name === 'node_modules') return []
    const fullPath = path.join(dir, entry.name)
    if (entry.isDirectory()) return listMarkdownFiles(fullPath)
    return entry.isFile() && /\.md$/i.test(entry.name) ? [fullPath] : []
  })
}

export function buildSearchIndex(dir = defaultDocsDir) {
  const documents = listMarkdownFiles(dir).map((filePath) => ({
    filePath,
    raw: fs.readFileSync(filePath, 'utf8'),
  }))
  return buildSearchEntries(documents, dir)
}

export function docsSearchIndexPlugin() {
  let payload = ''
  let isSsrBuild = false
  const createPayload = () => JSON.stringify(buildSearchIndex())

  return {
    name: 'docs-search-index',
    configResolved(config) {
      isSsrBuild = Boolean(config.build?.ssr)
    },
    configureServer(server) {
      server.middlewares.use((req, res, next) => {
        const requestPath = String(req.url || '').split('?')[0]
        if (!requestPath.endsWith('/search-index.json')) return next()
        res.statusCode = 200
        res.setHeader('Content-Type', 'application/json; charset=utf-8')
        res.setHeader('Cache-Control', 'no-cache')
        res.end(createPayload())
      })
    },
    buildStart() {
      payload = createPayload()
    },
    generateBundle() {
      if (isSsrBuild) return
      this.emitFile({ type: 'asset', fileName: 'search-index.json', source: payload || createPayload() })
    },
  }
}
