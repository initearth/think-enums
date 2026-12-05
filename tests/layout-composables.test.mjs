import assert from 'node:assert/strict'
import test from 'node:test'
import { buildSummary, wrapSearchIndex } from '../docs/.vitepress/theme/composables/useSearch.js'
import { collectLinks } from '../docs/.vitepress/theme/composables/useNavigation.js'
import { isLightColor } from '../docs/.vitepress/theme/composables/useTheme.js'

test('wrapSearchIndex wraps in both directions', () => {
  assert.equal(wrapSearchIndex(3, 3), 0)
  assert.equal(wrapSearchIndex(-1, 3), 2)
  assert.equal(wrapSearchIndex(7, 3), 1)
  assert.equal(wrapSearchIndex(0, 0), -1)
})

test('buildSummary centres the matched keyword', () => {
  const summary = buildSummary(`${'a'.repeat(50)}关键词${'b'.repeat(90)}`, '关键词')

  assert.ok(summary.startsWith('…'))
  assert.ok(summary.endsWith('…'))
  assert.ok(summary.includes('关键词'))
})

test('collectLinks flattens nested sidebar groups', () => {
  const links = collectLinks({
    first: [
      { text: 'A', link: '/a' },
      { text: 'B', items: [{ text: 'C', link: '/c' }] },
    ],
  })

  assert.deepEqual(links, [
    { text: 'A', link: '/a' },
    { text: 'C', link: '/c' },
  ])
})

test('isLightColor detects light and dark accents', () => {
  assert.equal(isLightColor('#ffffff'), true)
  assert.equal(isLightColor('#000000'), false)
})
