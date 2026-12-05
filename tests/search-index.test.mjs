import assert from 'node:assert/strict'
import path from 'node:path'
import test from 'node:test'
import {
  buildSearchEntries,
  buildSearchIndex,
  buildSearchIndexManifest,
  buildSearchManifest,
  docsSearchIndexPlugin,
  slugifyHeading,
} from '../docs/.vitepress/search-index.js'

test('slugifyHeading matches VitePress heading anchors', () => {
  assert.equal(slugifyHeading('1. 定义枚举'), '_1-定义枚举')
  assert.equal(slugifyHeading('可选：生成 PHPDoc 文档'), '可选-生成-phpdoc-文档')
  assert.equal(slugifyHeading('Composer 安装'), 'composer-安装')
  assert.equal(slugifyHeading('EnhancedEnum'), 'enhancedenum')
})

test('buildSearchEntries emits page and section entries with only three fields', () => {
  const rootDir = path.resolve('docs')
  const entries = buildSearchEntries(
    [
      {
        filePath: path.join(rootDir, 'guide', 'demo.md'),
        raw: [
          '---',
          'title: 演示页面',
          '---',
          '',
          '# 演示页面',
          '',
          '页面介绍文本。',
          '',
          '## 基础查询',
          '',
          '第一节内容。',
          '',
          '## 基础查询',
          '',
          '重复标题内容。',
        ].join('\n'),
      },
    ],
    rootDir,
  )

  assert.deepEqual(
    entries.map((entry) => entry.link),
    ['/guide/demo', '/guide/demo#基础查询', '/guide/demo#基础查询-1'],
  )
  assert.equal(entries[1].text, '演示页面 · 基础查询')
  assert.ok(entries.every((entry) => Object.keys(entry).sort().join(',') === 'link,summary,text'))
})

test('buildSearchIndex stays small and contains section anchors', () => {
  const entries = buildSearchIndex()
  assert.ok(entries.length > 0)
  assert.ok(entries.some((entry) => entry.link.includes('#')))
  assert.ok(entries.every((entry) => Object.keys(entry).sort().join(',') === 'link,summary,text'))
  assert.ok(JSON.stringify(entries).length < 25 * 1024)
})

test('buildSearchManifest records skipped pages and sections', () => {
  const rootDir = path.resolve('docs')
  const manifest = buildSearchManifest(
    [
      {
        filePath: path.join(rootDir, 'guide', 'demo.md'),
        raw: [
          '---',
          'title: 演示页面',
          '---',
          '',
          '## 空小节',
          '',
          '## 有内容',
          '',
          '正文。',
        ].join('\n'),
      },
    ],
    rootDir,
  )

  assert.deepEqual(
    manifest.entries.map((entry) => entry.link),
    ['/guide/demo#有内容']
  )
  assert.deepEqual(manifest.skipped, [
    { link: '/guide/demo', reason: 'empty-page-summary' },
    { link: '/guide/demo#空小节', reason: 'empty-section-summary' },
  ])
  assert.deepEqual(buildSearchIndexManifest(), {
    entries: buildSearchIndex(),
    skipped: buildSearchIndexManifest().skipped,
  })
})

test('docsSearchIndexPlugin watches markdown and still serves JSON after invalidation', () => {
  const plugin = docsSearchIndexPlugin()
  const watchers = {}
  const middlewares = []
  plugin.configureServer({
    watcher: { on: (event, handler) => { watchers[event] = handler } },
    middlewares: { use: (handler) => middlewares.push(handler) },
  })

  assert.deepEqual(Object.keys(watchers).sort(), ['add', 'change', 'unlink'])
  watchers.add('docs/guide/new.md')
  watchers.change('docs/guide/new.md')
  watchers.unlink('docs/guide/style.css')

  const headers = {}
  let body = ''
  let nextCalled = false
  const response = {
    statusCode: 0,
    setHeader(name, value) { headers[name] = value },
    end(value) { body = value },
  }
  middlewares[0]({ url: '/search-index.json' }, response, () => { nextCalled = true })

  assert.equal(nextCalled, false)
  assert.equal(response.statusCode, 200)
  assert.equal(headers['Content-Type'], 'application/json; charset=utf-8')
  assert.ok(Array.isArray(JSON.parse(body)))
})
