import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'
import { themeInitScript } from './theme/color-schemes.js'

const docsDir = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')

function unquote(value = '') {
  return value.replace(/^['"]|['"]$/g, '').trim()
}

function listMarkdownFiles(dir) {
  return fs.readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
    if (entry.name.startsWith('.') || entry.name === 'node_modules') return []
    const fullPath = path.join(dir, entry.name)
    if (entry.isDirectory()) return listMarkdownFiles(fullPath)
    return entry.isFile() && /\.md$/i.test(entry.name) ? [fullPath] : []
  })
}

function stripFrontmatter(raw = '') {
  return String(raw).replace(/^---\r?\n[\s\S]*?\r?\n---(\r?\n|$)/, '')
}

function normalizeMarkdownText(raw = '') {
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

function extractMarkdownTitle(raw = '', link = '') {
  const source = stripFrontmatter(raw)
  const heading = source.match(/^\s*#\s+(.+?)\s*$/m)
  if (heading) return heading[1].replace(/[`*_[\]()]/g, '').trim()
  const metaTitle = raw.match(/^title:\s*(.+?)\s*$/m)
  if (metaTitle) return unquote(metaTitle[1])
  const heroName = raw.match(/^hero:[\s\S]*?^\s{2}name:\s*(.+?)\s*$/m)
  return heroName ? unquote(heroName[1]) : link
}

function extractFrontmatterSummary(raw = '') {
  const frontmatter = raw.match(/^---\r?\n([\s\S]*?)\r?\n---(?:\r?\n|$)/)?.[1] ?? ''
  return frontmatter
    .split(/\r?\n/)
    .map((line) => line.match(/^\s*(?:text|tagline|details|description):\s*(.+?)\s*$/)?.[1])
    .filter(Boolean)
    .map(unquote)
    .join(' ')
}

function markdownPathToLink(filePath) {
  const relative = path.relative(docsDir, filePath).replace(/\\/g, '/').replace(/\.md$/i, '')
  if (relative === 'index' || /README$/i.test(relative)) return '/'
  if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`
  return `/${relative}`
}

function buildSearchIndex() {
  return listMarkdownFiles(docsDir)
    .filter((filePath) => !/README\.md$/i.test(filePath))
    .map((filePath) => {
      const raw = fs.readFileSync(filePath, 'utf8')
      const link = markdownPathToLink(filePath)
      const content = normalizeMarkdownText(raw) || extractFrontmatterSummary(raw)
      return {
        text: extractMarkdownTitle(raw, link),
        link,
        summary: content.slice(0, 420),
      }
    })
    .filter((item) => item.text && item.link && item.summary)
    .sort((a, b) => a.link.localeCompare(b.link, 'zh-CN'))
}

function docsSearchIndexPlugin() {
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

// ══════════════════════════════════════════════════════════
// 仓库 / 包信息
// ══════════════════════════════════════════════════════════
const OWNER = 'initearth'
const REPO = 'think-enums'
const PKG_TITLE = 'think-enums'
const PKG_DESC = 'PHP 枚举增强工具，内置 ThinkPHP 8 多语言适配'
// 项目页默认 base 为 /<repo>/；自定义域名或本地根路径可设置 VITEPRESS_BASE=/。
// ══════════════════════════════════════════════════════════

const rawBase = process.env.VITEPRESS_BASE || `/${REPO}/`
const base = rawBase.endsWith('/') ? rawBase : `${rawBase}/`
const assetBase = base
const siteUrl = 'https://initearth.github.io/think-enums/'
const repoUrl = `https://github.com/${OWNER}/${REPO}`

export default {
  base,
  lang: 'zh-CN',
  title: PKG_TITLE,
  description: PKG_DESC,
  cleanUrls: true,
  lastUpdated: false,
  ignoreDeadLinks: false,
  appearance: false,
  srcExclude: ['README.md'],

  vite: {
    plugins: [docsSearchIndexPlugin()],
    server: {
      watch: {
        ignored: ['**/docs/.vitepress/dist/**', '**/.vitepress/dist/**'],
      },
    },
  },

  head: [
    ['link', { rel: 'icon', type: 'image/svg+xml', href: `${assetBase}favicon.svg` }],
    ['meta', { name: 'theme-color', content: '#ffffff' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:image', content: `${siteUrl}logo.png` }],
    ['meta', { name: 'twitter:card', content: 'summary' }],
    ['script', {}, themeInitScript()],
  ],

  transformHead({ page, title, description }) {
    const normalized = String(page ?? '')
      .replace(/\\/g, '/')
      .replace(/\.md$/, '')
      .replace(/\/index$/, '/')
    const path = normalized === 'index' ? '' : normalized.replace(/^\//, '')
    const pageUrl = `${siteUrl}${path}`
    return [
      ['link', { rel: 'canonical', href: pageUrl }],
      ['meta', { property: 'og:url', content: pageUrl }],
      ['meta', { property: 'og:title', content: title }],
      ['meta', { property: 'og:description', content: description }],
    ]
  },

  themeConfig: {
    logo: '/logo.svg',

    sidebar: [
      {
        text: '开始使用',
        collapsed: false,
        items: [
          { text: '简介', link: '/guide/' },
          { text: '环境要求', link: '/guide/requirements' },
          { text: '安装', link: '/guide/installation' },
          { text: '快速开始', link: '/guide/quickstart' },
        ],
      },
      {
        text: '核心能力',
        collapsed: false,
        items: [
          { text: '定义枚举', link: '/guide/enums' },
          { text: '多语言', link: '/guide/i18n' },
          { text: '缓存与生命周期', link: '/guide/lifecycle' },
        ],
      },
      {
        text: 'API',
        collapsed: false,
        items: [
          { text: '总览', link: '/api/' },
          { text: 'EnumEnhance', link: '/api/enum-enhance' },
          { text: 'EnumI18n', link: '/api/enum-i18n' },
          { text: '类型与异常', link: '/api/types' },
        ],
      },
      {
        text: '帮助与资源',
        collapsed: false,
        items: [
          { text: '常见问题', link: '/guide/faq' },
          { text: '代码示例', link: `${repoUrl}/tree/main/examples` },
        ],
      },
      {
        text: '项目信息',
        collapsed: false,
        items: [
          { text: '版本说明', link: '/changelog' },
          { text: '关于我们', link: '/about' },
        ],
      },
    ],
  },
}
