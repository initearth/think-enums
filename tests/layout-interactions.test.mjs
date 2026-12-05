/* global AbortController, setTimeout */
import assert from 'node:assert/strict'
import { afterEach, test } from 'node:test'
import { Window } from 'happy-dom'
import {
  COLOR_STORAGE_KEY,
  LEGACY_COLOR_STORAGE_KEY,
  LEGACY_THEME_STORAGE_KEY,
  THEME_STORAGE_KEY,
} from '../docs/.vitepress/theme/color-schemes.js'
import { useTheme } from '../docs/.vitepress/theme/composables/useTheme.js'
import { closeActiveLayer, useOverlayLayer } from '../docs/.vitepress/theme/composables/useOverlayLayer.js'
import { useSearch } from '../docs/.vitepress/theme/composables/useSearch.js'
import { useSettings } from '../docs/.vitepress/theme/composables/useSettings.js'
import { useNavigation } from '../docs/.vitepress/theme/composables/useNavigation.js'
import { useCopyCode } from '../docs/.vitepress/theme/composables/useCopyCode.js'
import { useToc } from '../docs/.vitepress/theme/composables/useToc.js'

function setupDom(html = '') {
  const win = new Window({ url: 'https://example.test/' })
  win.document.body.innerHTML = html
  globalThis.window = win
  globalThis.document = win.document
  Object.defineProperty(globalThis, 'navigator', { configurable: true, value: win.navigator })
  globalThis.Element = win.Element
  globalThis.HTMLElement = win.HTMLElement
  win.Element.prototype.getClientRects = () => [{ width: 1, height: 1 }]
  win.Element.prototype.scrollIntoView = () => {}
  return win
}

afterEach(() => {
  closeActiveLayer()
  globalThis.window = undefined
  globalThis.document = undefined
  Object.defineProperty(globalThis, 'navigator', { configurable: true, value: undefined })
})

test('useTheme migrates legacy preferences and persists toggles', () => {
  const win = setupDom('<meta name="theme-color" content="#ffffff">')
  win.localStorage.setItem(LEGACY_THEME_STORAGE_KEY, 'dark')
  win.localStorage.setItem(LEGACY_COLOR_STORAGE_KEY, 'blue')
  win.matchMedia = () => ({ matches: false, addEventListener() {}, removeEventListener() {} })

  const theme = useTheme()
  theme.attachSystemListener()

  assert.equal(theme.dark.value, true)
  assert.equal(theme.activeColor.value, 'blue')
  assert.equal(win.document.documentElement.classList.contains('dark'), true)

  theme.toggleTheme()
  assert.equal(theme.dark.value, false)
  assert.equal(win.localStorage.getItem(THEME_STORAGE_KEY), 'light')
  assert.ok(win.localStorage.getItem(COLOR_STORAGE_KEY))
  theme.detachSystemListener()
})

test('useOverlayLayer traps Tab and restores the active layer state', () => {
  const win = setupDom('<div id="dialog"><button autofocus>first</button><button>last</button></div>')
  const signal = new AbortController().signal
  const overlay = useOverlayLayer({ signal, scheduleFrame: (callback) => callback() })
  const dialog = win.document.getElementById('dialog')
  const buttons = [...dialog.querySelectorAll('button')]

  overlay.createLayerController('search', () => {}, dialog)
  assert.equal(overlay.hasActiveLayer(), true)

  buttons[1].focus()
  win.document.dispatchEvent(new win.KeyboardEvent('keydown', { key: 'Tab', bubbles: true }))
  assert.equal(win.document.activeElement, buttons[0])

  buttons[0].focus()
  win.document.dispatchEvent(new win.KeyboardEvent('keydown', { key: 'Tab', shiftKey: true, bubbles: true }))
  assert.equal(win.document.activeElement, buttons[1])

  overlay.closeActiveLayer()
  assert.equal(overlay.hasActiveLayer(), false)
})

test('useOverlayLayer instances isolate active layers', () => {
  const win = setupDom('<div id="first"><button>first</button></div><div id="second"><button>second</button></div>')
  const first = useOverlayLayer({ signal: new AbortController().signal, scheduleFrame: (callback) => callback() })
  const second = useOverlayLayer({ signal: new AbortController().signal, scheduleFrame: (callback) => callback() })

  first.createLayerController('search', () => {}, win.document.getElementById('first'))
  second.createLayerController('settings', () => {}, win.document.getElementById('second'))

  assert.equal(first.hasActiveLayer(), true)
  assert.equal(second.hasActiveLayer(), true)

  first.closeActiveLayer()
  assert.equal(first.hasActiveLayer(), false)
  assert.equal(second.hasActiveLayer(), true)

  closeActiveLayer()
  assert.equal(first.hasActiveLayer(), false)
  assert.equal(second.hasActiveLayer(), false)
})

test('useSearch renders results and wraps keyboard selection', async () => {
  const win = setupDom('<input id="input"><p id="status"></p><div id="list"></div>')
  win.fetch = async () => ({
    ok: true,
    json: async () => [{ text: 'API', link: '/api/', summary: 'api summary' }],
  })

  const search = useSearch({
    withBase: (path) => path,
    externalAttrs: () => '',
    signal: new AbortController().signal,
    scheduleFrame: (callback) => callback(),
    isDisposed: () => false,
    overlay: {},
  })
  await search.loadSearchItems()

  const input = win.document.getElementById('input')
  const status = win.document.getElementById('status')
  const list = win.document.getElementById('list')
  assert.equal(search.renderSearchResults('API', list, { input, status }), 1)
  assert.equal(input.getAttribute('aria-expanded'), 'true')
  assert.match(status.textContent, /1/)

  assert.equal(search.setActiveSearchResult(input, list, -1), 0)
  assert.equal(input.getAttribute('aria-activedescendant'), 'docs-search-result-0')
  assert.equal(search.setActiveSearchResult(input, list, 1), 0)
})

test('useNavigation opens the mobile drawer and restores focus', async () => {
  const win = setupDom('<div id="side"><a href="/guide/">guide</a></div><button id="toggle">toggle</button>')
  win.matchMedia = () => ({ matches: true, addEventListener() {}, removeEventListener() {} })

  const navigation = useNavigation({
    site: { value: { base: '/', themeConfig: { sidebar: [] } } },
    page: { value: { relativePath: 'guide/faq.md' } },
    scheduleFrame: (callback) => callback(),
  })
  navigation.attachMobileListener()

  const toggle = win.document.getElementById('toggle')
  const firstLink = win.document.querySelector('#side a')
  navigation.toggleSidebar({ currentTarget: toggle })

  assert.equal(navigation.mobileSidebarOpen.value, true)
  assert.equal(win.document.activeElement, firstLink)

  await new Promise((resolve) => setTimeout(resolve, 300))
  navigation.toggleSidebar()
  assert.equal(navigation.mobileSidebarOpen.value, false)
  assert.equal(win.document.activeElement, toggle)
  navigation.disposeNavigation()
})

test('useCopyCode falls back to execCommand and resets button state', async () => {
  const win = setupDom('<div class="vp-doc"><div class="language-php"><pre><code>echo 1;</code></pre></div></div>')
  Object.defineProperty(win.navigator, 'clipboard', {
    configurable: true,
    value: { writeText: async () => { throw new Error('unavailable') } },
  })
  win.document.execCommand = () => true
  const messages = []
  const copy = useCopyCode({
    signal: new AbortController().signal,
    toast: (message) => messages.push(message),
  })

  copy.applyDocsEnhancements()
  const button = win.document.querySelector('.docs-copy-btn')
  assert.ok(button)
  button.click()
  await new Promise((resolve) => setTimeout(resolve, 0))

  assert.equal(button.textContent, '已复制')
  assert.deepEqual(messages, ['已复制'])
  copy.disposeCopyTimers()
})

test('useToc tracks the nearest heading in the scroll container', () => {
  const win = setupDom(`
    <div class="docs-layout"><div class="layui-tab-item"></div></div>
    <div class="docs-content-card"><div class="vp-doc">
      <h2 id="section-a">A</h2>
      <h3 id="section-b">B</h3>
    </div></div>
  `)
  const scroller = win.document.querySelector('.layui-tab-item')
  Object.defineProperty(scroller, 'scrollTop', { configurable: true, writable: true, value: 0 })
  Object.defineProperty(scroller, 'clientHeight', { configurable: true, value: 100 })
  Object.defineProperty(scroller, 'scrollHeight', { configurable: true, value: 1000 })
  scroller.getBoundingClientRect = () => ({ top: 0 })
  win.document.getElementById('section-a').getBoundingClientRect = () => ({ top: 200 })
  win.document.getElementById('section-b').getBoundingClientRect = () => ({ top: 50 })

  const toc = useToc({ signal: new AbortController().signal })
  toc.collectHeadings()
  toc.refreshDocsScroller()
  toc.updateActiveHeading()

  assert.equal(toc.activeHeading.value, 'section-b')
  toc.disposeToc()
})

test('useSearch opens a layui layer and closes it from result selection', async () => {
  const win = setupDom('<button id="trigger">search</button>')
  const trigger = win.document.getElementById('trigger')
  trigger.focus()
  const opened = []
  const closed = []
  const layuiApi = {
    layer: {
      open: (options) => { opened.push(options) },
      close: (index) => { closed.push(index) },
    },
  }
  const overlay = useOverlayLayer({
    signal: new AbortController().signal,
    scheduleFrame: (callback) => callback(),
  })
  win.fetch = async () => ({
    ok: true,
    json: async () => [
      { text: 'API', link: '/api/', summary: 'api summary' },
      ...Array.from({ length: 11 }, (_, index) => ({
        text: `其他页面 ${index}`,
        link: `/other-${index}`,
        summary: 'other summary',
      })),
    ],
  })
  const search = useSearch({
    withBase: (path) => path,
    externalAttrs: () => '',
    signal: new AbortController().signal,
    scheduleFrame: (callback) => callback(),
    isDisposed: () => false,
    overlay,
  })

  search.openSearch(layuiApi)
  assert.equal(opened.length, 1)
  assert.equal(opened[0].type, 1)
  assert.deepEqual(opened[0].area, ['640px', 'auto'])

  const layero = win.document.createElement('div')
  layero.innerHTML = opened[0].content
  win.document.body.appendChild(layero)
  opened[0].success(layero, 7)
  assert.equal(overlay.hasActiveLayer(), true)

  const input = layero.querySelector('#docs-search-input')
  const list = layero.querySelector('#docs-search-results')
  const status = layero.querySelector('#docs-search-status')
  assert.equal(win.document.activeElement, input)

  await search.loadSearchItems()
  await new Promise((resolve) => setTimeout(resolve, 0))
  input.value = 'API'
  search.renderSearchResults('API', list, { input, status })
  assert.equal(status.textContent, '找到 1 条结果')
  search.renderSearchResults('不存在的页面', list, { input, status })
  assert.equal(status.textContent, '没有找到匹配页面')
  search.renderSearchResults('API', list, { input, status })
  const link = list.querySelector('a[data-link]')
  assert.ok(link)

  link.click()
  assert.deepEqual(closed, [7])
  assert.equal(overlay.hasActiveLayer(), false)
  assert.equal(win.document.activeElement, trigger)
  opened[0].end()
})

test('useSettings opens a layui layer and applies theme choices', () => {
  const win = setupDom('<button id="trigger">settings</button>')
  const trigger = win.document.getElementById('trigger')
  trigger.focus()
  const opened = []
  const closed = []
  const layuiApi = {
    layer: {
      open: (options) => { opened.push(options) },
      close: (index) => { closed.push(index) },
    },
  }
  const overlay = useOverlayLayer({
    signal: new AbortController().signal,
    scheduleFrame: (callback) => callback(),
  })
  const theme = {
    dark: { value: false },
    activeColor: { value: 'blue' },
    toggleTheme() { this.dark.value = !this.dark.value },
    applyColor(color) { this.activeColor.value = color },
    isLightColor: () => false,
  }
  const messages = []
  const settings = useSettings({
    signal: new AbortController().signal,
    overlay,
    theme,
    toast: (message) => { messages.push(message) },
  })

  settings.openSettings(layuiApi)
  assert.equal(opened.length, 1)
  assert.equal(opened[0].closeBtn, 0)
  assert.equal(opened[0].offset, 'rt')
  assert.equal(opened[0].anim, 'slideLeft')

  const layero = win.document.createElement('div')
  layero.innerHTML = opened[0].content
  win.document.body.appendChild(layero)
  opened[0].success(layero, 9)
  assert.equal(overlay.hasActiveLayer(), true)

  const buttons = [...layero.querySelectorAll('button')]
  assert.equal(win.document.activeElement, buttons[0])
  buttons[buttons.length - 1].focus()
  win.document.dispatchEvent(new win.KeyboardEvent('keydown', { key: 'Tab', bubbles: true }))
  assert.equal(win.document.activeElement, buttons[0])

  const dark = layero.querySelector('[data-mode="dark"]')
  dark.click()
  assert.equal(theme.dark.value, true)
  assert.ok(dark.classList.contains('layui-this'))

  const color = layero.querySelector('[data-color]')
  color.click()
  assert.equal(theme.activeColor.value, color.dataset.color)
  assert.deepEqual(messages, ['已切换配色'])

  opened[0].end()
  assert.equal(overlay.hasActiveLayer(), false)
  assert.equal(win.document.activeElement, trigger)
  assert.deepEqual(closed, [])
})
