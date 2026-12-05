import assert from 'node:assert/strict'
import test from 'node:test'
import { escapeHtml, highlightHtml, rankSearchItems, scoreSearchItem } from '../docs/.vitepress/theme/search-utils.js'

test('escapeHtml prevents markup injection', () => {
  assert.equal(escapeHtml('<img src=x onerror="alert(1)">'), '&lt;img src=x onerror=&quot;alert(1)&quot;&gt;')
})

test('highlightHtml marks keyword matches without double escaping', () => {
  assert.equal(highlightHtml('Enum Enhance <script>', 'enum'), '<mark>Enum</mark> Enhance &lt;script&gt;')
  assert.equal(highlightHtml('<b>Enum</b>', 'enum'), '&lt;b&gt;<mark>Enum</mark>&lt;/b&gt;')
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
