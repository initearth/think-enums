import assert from 'node:assert/strict'
import { Buffer } from 'node:buffer'
import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import process from 'node:process'
import test from 'node:test'
import { gzipSync } from 'node:zlib'
import { themeInitScript } from '../docs/.vitepress/theme/color-schemes.js'

const dist = join(process.cwd(), 'docs', '.vitepress', 'dist')
const assets = join(dist, 'assets')
const publicDir = join(process.cwd(), 'docs', 'public')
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

test('public images stay under size budgets', () => {
  const files = readdirSync(publicDir).filter((name) => /\.(png|svg)$/.test(name))
  assert.ok(files.length > 0, '未找到公开图片资源')

  const budgets = {
    '.png': { raw: 64 * KiB, gzip: 64 * KiB },
    '.svg': { raw: 2 * KiB, gzip: 1 * KiB },
  }

  for (const name of files) {
    const extension = name.slice(name.lastIndexOf('.'))
    const budget = budgets[extension]
    assert.ok(budget, `未配置图片体积预算：${name}`)

    const buffer = readFileSync(join(publicDir, name))
    assert.ok(buffer.length <= budget.raw, `${name} 原始体积 ${format(buffer.length)} 超过预算 ${format(budget.raw)}`)
    assert.ok(gzipSync(buffer).length <= budget.gzip, `${name} gzip ${format(gzipSync(buffer).length)} 超过预算 ${format(budget.gzip)}`)
  }
})

test('inline theme script stays under size budget', () => {
  const script = themeInitScript()
  const raw = Buffer.byteLength(script)
  const gzip = gzipSync(script).length

  assert.ok(raw <= 10 * KiB, `内联主题脚本原始体积 ${format(raw)} 超过预算 ${format(10 * KiB)}`)
  assert.ok(gzip <= 2 * KiB, `内联主题脚本 gzip ${format(gzip)} 超过预算 ${format(2 * KiB)}`)
})

test('OG image declares dimensions in config', () => {
  const config = readFileSync(join(process.cwd(), 'docs', '.vitepress', 'config.js'), 'utf8')
  assert.match(config, /og:image:width[^\n]*663/, 'config.js 缺少 og:image:width')
  assert.match(config, /og:image:height[^\n]*663/, 'config.js 缺少 og:image:height')
})
