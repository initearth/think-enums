import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { test } from 'node:test'
import { ref } from 'vue'
import { useNavigation } from '../docs/.vitepress/theme/composables/useNavigation.js'

const layout = readFileSync(new URL('../docs/.vitepress/theme/Layout.vue', import.meta.url), 'utf8')
const sidebar = readFileSync(new URL('../docs/.vitepress/theme/components/DocsSidebar.vue', import.meta.url), 'utf8')
const navigationSource = readFileSync(
  new URL('../docs/.vitepress/theme/composables/useNavigation.js', import.meta.url),
  'utf8',
)

test('Layout forwards navigation expandedGroups to DocsSidebar', () => {
  assert.match(layout, /const\s*\{[\s\S]*?\bexpandedGroups\b[\s\S]*?\}\s*=\s*navigation/)
  assert.match(layout, /:expanded-groups="expandedGroups"/)
  assert.match(sidebar, /expandedGroups:\s*\{/)
  assert.match(navigationSource, /^\s*expandedGroups,\s*$/m)
})

test('useNavigation exposes toggleable expandedGroups', () => {
  const navigation = useNavigation({
    site: ref({ themeConfig: { sidebar: [] } }),
    page: ref({ relativePath: 'index.md' }),
    scheduleFrame: (callback) => callback(),
  })

  assert.deepEqual(navigation.expandedGroups.value, {})
  navigation.onSideGroupClick(
    { stopImmediatePropagation() {} },
    { text: '开始使用', items: [{ text: 'quickstart', link: '/guide/quickstart' }] },
  )
  assert.deepEqual(navigation.expandedGroups.value, { 开始使用: false })
})
