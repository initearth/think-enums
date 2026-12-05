import assert from 'node:assert/strict'
import fs from 'node:fs'
import os from 'node:os'
import path from 'node:path'
import process from 'node:process'
import test from 'node:test'

const dist = path.resolve(process.cwd(), 'docs', '.vitepress', 'dist')

function decodeEntities(value = '') {
  return String(value)
    .replace(/&#x([0-9a-f]+);/gi, (_, hex) => String.fromCodePoint(Number.parseInt(hex, 16)))
    .replace(/&#(\d+);/g, (_, decimal) => String.fromCodePoint(Number(decimal)))
    .replace(/&quot;/g, '"')
    .replace(/&apos;|&#39;/g, "'")
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&amp;/g, '&')
}

function plainText(value = '') {
  return decodeEntities(
    String(value)
      .replace(/<div class="language-[^"]*"[\s\S]*?<\/div>/g, ' ')
      .replace(/<pre\b[^>]*>[\s\S]*?<\/pre>/g, ' ')
      .replace(/<div class="next-and-prev"[\s\S]*?<\/div>/g, ' ')
      .replace(/<footer\b[^>]*>[\s\S]*?<\/footer>/g, ' ')
      .replace(/<[^>]+>/g, ' ')
  )
    .replace(/\u200b/g, '')
    .replace(/\s+/g, ' ')
    .trim()
}

function htmlFiles(dir) {
  return fs.readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
    const full = path.join(dir, entry.name)
    if (entry.isDirectory()) return htmlFiles(full)

    return entry.isFile() && entry.name.endsWith('.html') ? [full] : []
  })
}

function pathnameFromHtml(file, rootDir) {
  let relative = path.relative(rootDir, file).split(path.sep).join('/')
  if (relative === '404.html') return null

  relative = relative.replace(/\.html$/, '')
  if (relative === 'index') return '/'
  if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`

  return `/${relative}`
}

function contentHtml(html) {
  const mainStart = html.search(/<main\b/)
  if (mainStart === -1) return html

  const mainEnd = html.indexOf('</main>', mainStart)
  return mainEnd === -1 ? html : html.slice(0, mainEnd)
}

function pageTitle(html) {
  const match = html.match(/<h1\b[^>]*>([\s\S]*?)<\/h1>/)

  return match ? plainText(match[1]) : ''
}

function sectionAnchors(html) {
  const anchors = []
  for (const match of html.matchAll(/<h([23])\b[^>]*\sid="([^"]+)"[^>]*>([\s\S]*?)<\/h\1>/g)) {
    const end = match.index + match[0].length
    const next = html.slice(end).search(/<h[123]\b/)
    const body = next === -1 ? html.slice(end) : html.slice(end, end + next)
    if (plainText(body) === '') continue

    anchors.push(match[2])
  }

  return anchors
}

export function collectSearchCoverageIssues(rootDir = dist) {
  const indexPath = path.join(rootDir, 'search-index.json')
  if (!fs.existsSync(indexPath)) return [`缺少构建产物：${indexPath}`]

  let entries
  try {
    entries = JSON.parse(fs.readFileSync(indexPath, 'utf8'))
  } catch (error) {
    return [`search-index.json 解析失败：${error instanceof Error ? error.message : String(error)}`]
  }

  const byLink = new Map(
    (Array.isArray(entries) ? entries : [])
      .filter((entry) => entry && typeof entry === 'object')
      .map((entry) => [String(entry.link ?? ''), entry])
  )
  const issues = []

  for (const file of htmlFiles(rootDir).sort()) {
    const pathname = pathnameFromHtml(file, rootDir)
    if (pathname === null) continue

    const html = contentHtml(fs.readFileSync(file, 'utf8'))
    const title = pageTitle(html)
    const pageEntry = byLink.get(pathname)
    if (!pageEntry) {
      issues.push(`缺少页面条目：${pathname}`)
    } else if (title !== '' && pageEntry.text !== title) {
      issues.push(`页面标题不一致：${pathname}（索引 ${pageEntry.text}，页面 ${title}）`)
    }

    for (const anchor of sectionAnchors(html)) {
      if (!byLink.has(`${pathname}#${anchor}`)) {
        issues.push(`缺少小节条目：${pathname}#${anchor}`)
      }
    }
  }

  return issues
}

test('search index covers every built page and indexable heading', () => {
  assert.ok(fs.existsSync(dist), `请先运行 npm run docs:build：${dist}`)
  assert.deepEqual(collectSearchCoverageIssues(), [])
})

test('coverage check reports missing page and heading entries', () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), 'think-enums-search-coverage-'))
  try {
    fs.mkdirSync(path.join(root, 'guide'), { recursive: true })
    fs.writeFileSync(
      path.join(root, 'guide', 'demo.html'),
      '<main><h1 id="demo">Demo</h1><h2 id="version">Version</h2><h3 id="added">Added</h3><p>Item</p></main>'
    )
    fs.writeFileSync(path.join(root, '404.html'), '<main><h1>404</h1></main>')
    fs.writeFileSync(
      path.join(root, 'search-index.json'),
      JSON.stringify([{ link: '/guide/demo', text: 'Wrong', summary: 'intro' }])
    )

    const issues = collectSearchCoverageIssues(root)
    assert.ok(issues.some((issue) => issue.includes('页面标题不一致：/guide/demo')))
    assert.ok(issues.some((issue) => issue.includes('缺少小节条目：/guide/demo#added')))
    assert.ok(!issues.some((issue) => issue.includes('/guide/demo#version')))
    assert.ok(!issues.some((issue) => issue.includes('404')))
  } finally {
    fs.rmSync(root, { recursive: true, force: true })
  }
})
