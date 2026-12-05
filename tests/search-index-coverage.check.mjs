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
  return decodeEntities(String(value).replace(/<[^>]+>/g, ' '))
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
  return [...html.matchAll(/<h([23])\b[^>]*\sid="([^"]+)"[^>]*>/g)].map((match) => match[2])
}

function readJson(file) {
  try {
    return JSON.parse(fs.readFileSync(file, 'utf8'))
  } catch (error) {
    return { error: error instanceof Error ? error.message : String(error) }
  }
}

export function collectSearchCoverageIssues(rootDir = dist) {
  const indexPath = path.join(rootDir, 'search-index.json')
  const manifestPath = path.join(rootDir, 'search-index-manifest.json')
  if (!fs.existsSync(indexPath)) return [`缺少构建产物：${indexPath}`]
  if (!fs.existsSync(manifestPath)) return [`缺少构建产物：${manifestPath}`]

  const entries = readJson(indexPath)
  const manifest = readJson(manifestPath)
  if (entries.error) return [`search-index.json 解析失败：${entries.error}`]
  if (manifest.error) return [`search-index-manifest.json 解析失败：${manifest.error}`]
  if (!Array.isArray(entries)) return ['search-index.json 必须是数组']
  if (!manifest || !Array.isArray(manifest.entries) || !Array.isArray(manifest.skipped)) {
    return ['search-index-manifest.json 必须包含 entries 与 skipped 数组']
  }

  const issues = []
  if (JSON.stringify(manifest.entries) !== JSON.stringify(entries)) {
    issues.push('search-index.json 与 manifest.entries 不一致')
  }

  const entryByLink = new Map(
    entries
      .filter((entry) => entry && typeof entry === 'object')
      .map((entry) => [String(entry.link ?? ''), entry])
  )
  const skippedLinks = new Set(
    manifest.skipped
      .filter((item) => item && typeof item === 'object')
      .map((item) => String(item.link ?? ''))
  )
  const knownLinks = new Set([...entryByLink.keys(), ...skippedLinks])

  for (const file of htmlFiles(rootDir).sort()) {
    const pathname = pathnameFromHtml(file, rootDir)
    if (pathname === null) continue

    const html = contentHtml(fs.readFileSync(file, 'utf8'))
    const title = pageTitle(html)
    const pageEntry = entryByLink.get(pathname)
    if (!pageEntry && !skippedLinks.has(pathname)) {
      issues.push(`缺少页面条目或跳过说明：${pathname}`)
    } else if (pageEntry && title !== '' && pageEntry.text !== title) {
      issues.push(`页面标题不一致：${pathname}（索引 ${pageEntry.text}，页面 ${title}）`)
    }

    for (const anchor of sectionAnchors(html)) {
      const link = `${pathname}#${anchor}`
      if (!knownLinks.has(link)) {
        issues.push(`缺少小节条目或跳过说明：${link}`)
      }
    }
  }

  return issues
}

test('search index covers every built page and heading', () => {
  assert.ok(fs.existsSync(dist), `请先运行 npm run docs:build：${dist}`)
  assert.deepEqual(collectSearchCoverageIssues(), [])
})

test('coverage check honours manifest skips and reports missing entries', () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), 'think-enums-search-coverage-'))
  try {
    const entries = [{ link: '/guide/demo', text: 'Wrong', summary: 'intro' }]
    const manifest = {
      entries,
      skipped: [{ link: '/guide/demo#version', reason: 'empty-section-summary' }],
    }
    fs.mkdirSync(path.join(root, 'guide'), { recursive: true })
    fs.writeFileSync(
      path.join(root, 'guide', 'demo.html'),
      '<main><h1 id="demo">Demo</h1><h2 id="version">Version</h2><h3 id="added">Added</h3><p>Item</p></main>'
    )
    fs.writeFileSync(path.join(root, '404.html'), '<main><h1>404</h1></main>')
    fs.writeFileSync(path.join(root, 'search-index.json'), JSON.stringify(entries))
    fs.writeFileSync(path.join(root, 'search-index-manifest.json'), JSON.stringify(manifest))

    const issues = collectSearchCoverageIssues(root)
    assert.ok(issues.some((issue) => issue.includes('页面标题不一致：/guide/demo')))
    assert.ok(issues.some((issue) => issue.includes('缺少小节条目或跳过说明：/guide/demo#added')))
    assert.ok(!issues.some((issue) => issue.includes('/guide/demo#version')))
    assert.ok(!issues.some((issue) => issue.includes('404')))
  } finally {
    fs.rmSync(root, { recursive: true, force: true })
  }
})

test('coverage check detects manifest and index mismatch', () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), 'think-enums-search-coverage-'))
  try {
    fs.writeFileSync(
      path.join(root, 'search-index.json'),
      JSON.stringify([{ link: '/guide/demo', text: 'Demo', summary: 'intro' }])
    )
    fs.writeFileSync(
      path.join(root, 'search-index-manifest.json'),
      JSON.stringify({ entries: [], skipped: [] })
    )

    const issues = collectSearchCoverageIssues(root)
    assert.ok(issues.some((issue) => issue.includes('search-index.json 与 manifest.entries 不一致')))
  } finally {
    fs.rmSync(root, { recursive: true, force: true })
  }
})
