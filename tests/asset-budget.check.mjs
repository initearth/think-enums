import assert from 'node:assert/strict'
import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import process from 'node:process'
import test from 'node:test'
import { gzipSync } from 'node:zlib'

const dist = join(process.cwd(), 'docs', '.vitepress', 'dist')
const assets = join(dist, 'assets')
const KiB = 1024
const format = (bytes) => `${(bytes / KiB).toFixed(1)} KiB`

function gzipSize(file) {
  return gzipSync(readFileSync(file)).length
}

function assetFiles(extension) {
  assert.ok(existsSync(assets), `缺少构建产物目录：${assets}`)

  return readdirSync(assets)
    .filter((name) => name.endsWith(extension))
    .map((name) => join(assets, name))
}

function assertBudget(name, actual, limit) {
  assert.ok(actual <= limit, `${name} gzip ${format(actual)} 超过预算 ${format(limit)}`)
}

test('search index stays under gzip budget', () => {
  const file = join(dist, 'search-index.json')
  assert.ok(existsSync(file), `缺少构建产物：${file}`)
  assertBudget('search-index.json', gzipSize(file), 12 * KiB)
})

test('search index manifest stays under gzip and structure budget', () => {
  const file = join(dist, 'search-index-manifest.json')
  assert.ok(existsSync(file), `缺少构建产物：${file}`)
  assertBudget('search-index-manifest.json', gzipSize(file), 12 * KiB)

  const manifest = JSON.parse(readFileSync(file, 'utf8'))
  assert.ok(manifest && typeof manifest === 'object', 'search-index-manifest.json 必须是对象')
  assert.deepEqual(Object.keys(manifest).sort(), ['entries', 'skipped'])
  assert.ok(Array.isArray(manifest.entries) && manifest.entries.length > 0)
  assert.ok(manifest.entries.length <= 96, `manifest entries ${manifest.entries.length} 超过预算 96`)
  assert.ok(Array.isArray(manifest.skipped) && manifest.skipped.length <= 16, `manifest skipped 超过预算 16`)

  for (const entry of manifest.entries) {
    assert.equal(typeof entry.text, 'string')
    assert.equal(typeof entry.link, 'string')
    assert.equal(typeof entry.summary, 'string')
    assert.ok(entry.summary.length <= 420, `manifest 摘要过长：${entry.link}`)
  }

  for (const skipped of manifest.skipped) {
    assert.equal(typeof skipped.link, 'string')
    assert.equal(typeof skipped.reason, 'string')
    assert.ok(skipped.reason.length <= 64, `manifest 跳过理由过长：${skipped.link}`)
  }
})

test('JS assets stay under gzip budget', () => {
  const files = assetFiles('.js')
  assert.ok(files.length > 0, '未找到 JS 构建产物')
  assertBudget('JS 资源', files.reduce((total, file) => total + gzipSize(file), 0), 96 * KiB)
})

test('CSS assets stay under gzip budget', () => {
  const files = assetFiles('.css')
  assert.ok(files.length > 0, '未找到 CSS 构建产物')
  assertBudget('CSS 资源', files.reduce((total, file) => total + gzipSize(file), 0), 64 * KiB)
})
