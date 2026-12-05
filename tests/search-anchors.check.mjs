import assert from 'node:assert/strict'
import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'
import test from 'node:test'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const dist = path.join(root, 'docs', '.vitepress', 'dist')
const indexPath = path.join(dist, 'search-index.json')

function resolveHtml(pathname = '') {
  const clean = pathname.replace(/^\//, '').replace(/\/$/, '')
  const candidates = clean
    ? [path.join(dist, `${clean}.html`), path.join(dist, clean, 'index.html')]
    : [path.join(dist, 'index.html')]

  return candidates.find((candidate) => fs.existsSync(candidate)) ?? null
}

function decode(value) {
  try {
    return decodeURIComponent(value)
  } catch {
    return value
  }
}

test('every search index anchor resolves to one built element id', () => {
  assert.ok(fs.existsSync(indexPath), '请先运行 npm run docs:build')

  const entries = JSON.parse(fs.readFileSync(indexPath, 'utf8'))
  const failures = []
  const htmlCache = new Map()

  for (const entry of entries) {
    const [pathname, hash] = String(entry.link ?? '').split('#')
    if (!hash) continue

    const htmlPath = resolveHtml(pathname)
    if (!htmlPath) {
      failures.push(`${entry.link}: 找不到对应的 HTML 产物`)
      continue
    }

    let ids = htmlCache.get(htmlPath)
    if (!ids) {
      const html = fs.readFileSync(htmlPath, 'utf8')
      ids = [...html.matchAll(/\sid="([^"]+)"/g)].map((match) => decode(match[1]))
      htmlCache.set(htmlPath, ids)
    }

    const expected = decode(hash)
    const count = ids.filter((id) => id === expected).length
    if (count !== 1) {
      failures.push(`${entry.link}: 匹配到 ${count} 个 id="${expected}"`)
    }
  }

  assert.deepEqual(failures, [])
})
