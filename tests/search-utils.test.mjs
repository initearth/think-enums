import assert from 'node:assert/strict'
import test from 'node:test'
import { escapeHtml, highlightHtml, rankSearchItems, scoreSearchItem, searchStatusMessage } from '../docs/.vitepress/theme/search-utils.js'

test('escapeHtml prevents markup injection', () => {
  assert.equal(escapeHtml('<img src=x onerror="alert(1)">'), '&lt;img src=x onerror=&quot;alert(1)&quot;&gt;')
})

test('highlightHtml marks keyword matches without double escaping', () => {
  assert.equal(highlightHtml('Enum Enhance <script>', 'enum'), '<mark>Enum</mark> Enhance &lt;script&gt;')
  assert.equal(highlightHtml('<b>Enum</b>', 'enum'), '&lt;b&gt;<mark>Enum</mark>&lt;/b&gt;')
})

test('searchStatusMessage covers loading, empty and result states', () => {
  assert.equal(searchStatusMessage('loading'), '搜索索引加载中…')
  assert.equal(searchStatusMessage('error'), '搜索索引加载失败，请稍后重试')
  assert.equal(searchStatusMessage('ready', 12), '共 12 条文档')
  assert.equal(searchStatusMessage('ready', 42, false, 12), '显示前 12 条，共 42 条文档')
  assert.equal(searchStatusMessage('ready', 3, true), '找到 3 条结果')
  assert.equal(searchStatusMessage('ready', 0, true), '没有找到匹配页面')
})

test('scoreSearchItem prioritizes title over link and summary', () => {
  const exact = scoreSearchItem({ text: 'EnumI18n', link: '/api/enum-i18n', summary: 'other' }, 'EnumI18n')
  const section = scoreSearchItem({ text: 'API · EnumI18n', link: '/api/#enumi18n', summary: 'other' }, 'EnumI18n')
  const summary = scoreSearchItem({ text: 'API', link: '/api/', summary: 'EnumI18n service' }, 'EnumI18n')

  assert.ok(exact > section)
  assert.ok(section > summary)
})

test('rankSearchItems sorts by relevance and keeps original order for ties', () => {
  const items = [
    { text: 'API', link: '/api/', summary: 'EnumI18n first' },
    { text: 'EnumI18n', link: '/api/enum-i18n', summary: 'other' },
    { text: 'API', link: '/api/', summary: 'EnumI18n second' },
    { text: 'API · EnumI18n', link: '/api/#enumi18n', summary: 'other' },
  ]

  assert.deepEqual(rankSearchItems(items, 'EnumI18n').map((item) => item.summary), [
    'other',
    'other',
    'EnumI18n first',
    'EnumI18n second',
  ])
})
