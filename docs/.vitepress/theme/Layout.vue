<script>
// 弹层单例状态需要跨组件实例共享，因此放在普通 script 的模块作用域。
let activeLayer = null

function closeActiveLayer() {
  if (!activeLayer) return
  const current = activeLayer
  activeLayer = null
  current.close?.()
}
</script>

<script setup>
import { computed, getCurrentInstance, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import {
  colorSchemes,
  resolveColorScheme,
  getThemeVars,
  resolveThemeMode,
  themeMetaColors,
  THEME_STORAGE_KEY,
  COLOR_STORAGE_KEY,
  LEGACY_THEME_STORAGE_KEY,
  LEGACY_COLOR_STORAGE_KEY,
} from './color-schemes.js'
import { escapeHtml, highlightHtml, rankSearchItems, searchStatusMessage } from './search-utils.js'
import Home from './Home.vue'

// 直接从 app provides 读取 VitePress 数据，避免 Windows 盘符大小写导致
// 从 vitepress 包导入时加载到重复模块实例。
const provides = getCurrentInstance()?.appContext?.provides ?? {}
const vpData = Reflect.ownKeys(provides)
  .map((key) => provides[key])
  .find((item) => item && item.site && item.page && item.frontmatter) ?? {}
const site = vpData.site ?? computed(() => ({}))
const page = vpData.page ?? computed(() => ({}))
const frontmatter = vpData.frontmatter ?? computed(() => ({}))

function isExternal(path = '') {
  return /^(https?:)?\/\//.test(path)
}

function withBase(path = '') {
  if (isExternal(path)) return path
  const base = site.value?.base || '/'
  if (path.startsWith(base)) return path
  return `${base.replace(/\/$/, '')}/${path.replace(/^\//, '')}`
}

function externalAttrs(link = '') {
  return isExternal(link) ? ' target="_blank" rel="noopener noreferrer"' : ''
}

const isHome = computed(() => frontmatter.value.layout === 'home')
const siteLogo = computed(() => site.value?.themeConfig?.logo || '/logo.svg')
const feedback = ref('')
const dark = ref(false)
const sideCollapsed = ref(false)
const isSideToggling = ref(false)
const activeHeading = ref('')
const tocHeadings = ref([])
const activeColor = ref('default')
const expandedGroups = ref({})

let layuiApi = null
let disposed = false
const lifecycle = new AbortController()
let docsScroller = null
let sideToggleTimer = null
let layuiLoadTimer = null
let toastTimer = null
let themeQuery = null
let mobileQuery = null
let sidebarReturnFocus = null
const isMobile = ref(false)
const syncSidebarForViewport = () => {
  isMobile.value = mobileQuery?.matches ?? false
  if (isMobile.value) sideCollapsed.value = true
}
const mobileSidebarOpen = computed(() => isMobile.value && !sideCollapsed.value)
const copyResetTimers = new WeakMap()
const copyTimerIds = new Set()
const frameIds = new Set()

function scheduleFrame(callback) {
  const id = window.requestAnimationFrame(() => {
    frameIds.delete(id)
    if (!disposed) callback()
  })
  frameIds.add(id)
  return id
}

function cancelFrames() {
  frameIds.forEach((id) => window.cancelAnimationFrame(id))
  frameIds.clear()
}

function safeGet(key, fallback = '') {
  try {
    return window.localStorage.getItem(key) ?? fallback
  } catch {
    return fallback
  }
}

function safeSet(key, value) {
  try {
    window.localStorage.setItem(key, value)
  } catch {
    // localStorage 不可用时静默降级，不影响主题切换。
  }
}

function safeRemove(key) {
  try {
    window.localStorage.removeItem(key)
  } catch {
    // localStorage 不可用时静默降级。
  }
}

function readPreference(key, legacyKey, fallback = '') {
  const current = safeGet(key, '')
  const legacy = safeGet(legacyKey, '')
  if (legacy) {
    safeRemove(legacyKey)
    if (!current) {
      safeSet(key, legacy)
      return legacy
    }
  }
  return current || fallback
}

function isLightColor(hex = '') {
  const value = hex.replace('#', '')
  const r = parseInt(value.slice(0, 2), 16)
  const g = parseInt(value.slice(2, 4), 16)
  const b = parseInt(value.slice(4, 6), 16)
  return (r * 299 + g * 587 + b * 114) / 1000 > 160
}

function applyColor(id, persist = true) {
  const scheme = resolveColorScheme(id)
  activeColor.value = scheme.id
  Object.entries(getThemeVars(scheme, dark.value)).forEach(([name, value]) => {
    document.documentElement.style.setProperty(name, value)
  })
  if (persist) safeSet(COLOR_STORAGE_KEY, activeColor.value)
}

function applyTheme(value) {
  dark.value = value
  document.documentElement.classList.toggle('dark', dark.value)
  const meta = document.querySelector('meta[name="theme-color"]')
  if (meta) meta.setAttribute('content', themeMetaColors[dark.value ? 'dark' : 'light'])
  applyColor(activeColor.value, false)
}

function initTheme() {
  activeColor.value = resolveColorScheme(readPreference(COLOR_STORAGE_KEY, LEGACY_COLOR_STORAGE_KEY, 'default')).id
  const prefersDark = themeQuery?.matches ?? false
  applyTheme(resolveThemeMode(readPreference(THEME_STORAGE_KEY, LEGACY_THEME_STORAGE_KEY), prefersDark) === 'dark')
}

function syncSystemTheme(event) {
  if (readPreference(THEME_STORAGE_KEY, LEGACY_THEME_STORAGE_KEY)) return
  applyTheme(event.matches)
}

function toggleTheme() {
  applyTheme(!dark.value)
  safeSet(THEME_STORAGE_KEY, dark.value ? 'dark' : 'light')
}

const currentPath = computed(() => {
  const relative = (page.value?.relativePath || 'index.md').replace(/\\/g, '/').replace(/\.md$/, '')
  if (relative === 'index' || relative === 'README') return '/'
  if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`
  return `/${relative}`
})

function collectLinks(source, target = []) {
  if (Array.isArray(source)) {
    source.forEach((item) => {
      if (item.link) target.push({ text: item.text, link: item.link })
      if (item.items) collectLinks(item.items, target)
    })
  } else if (source && typeof source === 'object') {
    Object.values(source).forEach((list) => collectLinks(list, target))
  }
  return target
}

const sidebarGroups = computed(() => {
  const sidebar = site.value?.themeConfig?.sidebar ?? {}
  if (Array.isArray(sidebar)) return sidebar
  return Object.values(sidebar)[0] ?? []
})

const sideGroupIcons = ['layui-icon-home', 'layui-icon-component', 'layui-icon-util', 'layui-icon-app']
const sideIconMap = {
  开始使用: 'layui-icon-home',
  核心能力: 'layui-icon-component',
  API: 'layui-icon-util',
  帮助与资源: 'layui-icon-app',
  项目信息: 'layui-icon-read',
}

function sideIcon(text, index = 0) {
  return sideIconMap[text] ?? sideGroupIcons[index % sideGroupIcons.length]
}

function isGroupExpanded(group) {
  return Boolean(group.items?.length) && expandedGroups.value[group.text] !== false
}

function isSubgroupExpanded(group, item) {
  return Boolean(item.items?.length) && expandedGroups.value[`${group.text}/${item.text}`] !== false
}

const currentLinks = computed(() => collectLinks(sidebarGroups.value))

const prevItem = computed(() => {
  const index = currentLinks.value.findIndex((item) => item.link === currentPath.value)
  return index > 0 ? currentLinks.value[index - 1] : null
})

const nextItem = computed(() => {
  const index = currentLinks.value.findIndex((item) => item.link === currentPath.value)
  return index >= 0 ? currentLinks.value[index + 1] : null
})

function isActive(link = '') {
  const path = currentPath.value
  return path === link || (link !== '/' && path.startsWith(`${link}/`))
}

function toggleSidebar(event = null) {
  if (isSideToggling.value) return
  isSideToggling.value = true
  const opening = sideCollapsed.value
  sideCollapsed.value = !opening

  if (mobileQuery?.matches) {
    if (opening) {
      sidebarReturnFocus = event?.currentTarget ?? document.activeElement
      scheduleFrame(() => {
        document.querySelector('#side a, #side button')?.focus()
      })
    } else {
      const target = sidebarReturnFocus
      sidebarReturnFocus = null
      if (target && typeof target.focus === 'function' && document.contains(target)) {
        target.focus()
      }
    }
  }

  window.clearTimeout(sideToggleTimer)
  sideToggleTimer = window.setTimeout(() => {
    isSideToggling.value = false
  }, 280)
}

function onSideGroupClick(event, item, parent = null) {
  if (sideCollapsed.value && !isSideToggling.value) {
    event.stopImmediatePropagation()
    toggleSidebar()
    return
  }
  if (!item.items?.length) return
  const key = parent ? `${parent.text}/${item.text}` : item.text
  expandedGroups.value = {
    ...expandedGroups.value,
    [key]: !(expandedGroups.value[key] ?? true),
  }
}

function refreshPage() {
  window.location.reload()
}

const searchItems = ref([])
const searchStatus = ref('idle')
let searchIndexPromise = null

function loadSearchItems() {
  if (searchIndexPromise) return searchIndexPromise

  searchStatus.value = 'loading'
  searchIndexPromise = window
    .fetch(withBase('search-index.json'), { signal: lifecycle.signal })
    .then((response) => {
      if (!response.ok) throw new Error(`HTTP ${response.status}`)
      return response.json()
    })
    .then((items) => {
      searchItems.value = Array.isArray(items) ? items : []
      searchStatus.value = 'ready'
    })
    .catch((error) => {
      searchIndexPromise = null
      if (error?.name === 'AbortError' || disposed) return
      searchItems.value = []
      searchStatus.value = 'error'
    })

  return searchIndexPromise
}

function buildSummary(content = '', keyword = '') {
  const normalized = keyword.trim().toLowerCase()
  const index = normalized ? content.toLowerCase().indexOf(normalized) : -1
  const start = index >= 0 ? Math.max(0, index - 32) : 0
  const length = 110
  const fragment = content.slice(start, start + length).replace(/\s+/g, ' ').trim()
  if (!fragment) return ''
  return `${start > 0 ? '…' : ''}${fragment}${start + length < content.length ? '…' : ''}`
}

function renderSearchResults(keyword, listElement, options = {}) {
  const { input = null, status = null } = options
  const clearActive = () => {
    listElement.querySelectorAll('a[data-link]').forEach((link) => {
      link.classList.remove('is-active')
      link.setAttribute('aria-selected', 'false')
    })
    input?.removeAttribute('aria-activedescendant')
    input?.setAttribute('aria-expanded', 'false')
  }

  if (searchStatus.value !== 'ready') {
    const message = searchStatusMessage(searchStatus.value)
    listElement.innerHTML = `<p class="docs-search-empty">${escapeHtml(message)}</p>`
    if (status) status.textContent = message
    clearActive()
    return 0
  }

  const normalized = keyword.trim().toLowerCase()
  const items = rankSearchItems(searchItems.value, keyword)

  listElement.innerHTML = items.length
    ? items
        .map((item, index) => {
          const summary = buildSummary(item.summary, keyword)
          return `
            <a id="docs-search-result-${index}" role="option" aria-selected="false" tabindex="-1" href="${escapeHtml(withBase(item.link))}" data-link="${escapeHtml(item.link)}"${externalAttrs(item.link)}>
              <span>${highlightHtml(item.text, keyword)}</span>
              <code>${escapeHtml(item.link)}</code>
              ${summary ? `<small class="docs-search-summary">${highlightHtml(summary, keyword)}</small>` : ''}
            </a>
          `
        })
        .join('')
    : '<p class="docs-search-empty">没有找到匹配页面</p>'

  clearActive()
  if (status) {
    status.textContent = searchStatusMessage('ready', items.length, Boolean(normalized))
  }
  input?.setAttribute('aria-expanded', String(items.length > 0))
  return items.length
}

function setActiveSearchResult(input, list, index) {
  const links = Array.from(list.querySelectorAll('a[data-link]'))
  if (!links.length) return -1

  const next = ((index % links.length) + links.length) % links.length
  links.forEach((link, current) => {
    const active = current === next
    link.classList.toggle('is-active', active)
    link.setAttribute('aria-selected', String(active))
  })
  input.setAttribute('aria-activedescendant', links[next].id)
  links[next].scrollIntoView({ block: 'nearest' })
  return next
}

function collectHeadings() {
  tocHeadings.value = Array.from(document.querySelectorAll('.docs-content-card .vp-doc h2, .docs-content-card .vp-doc h3')).map((element) => ({
    slug: element.id,
    title: element.textContent.replace(/#/g, '').trim(),
    level: Number(element.tagName.slice(1)),
  }))
}

function getDocsScroller() {
  return document.querySelector('.docs-layout .layui-tab-item')
}

function refreshDocsScroller() {
  const scroller = getDocsScroller()
  if (docsScroller && docsScroller !== scroller) {
    docsScroller.removeEventListener('scroll', updateActiveHeading)
  }
  if (scroller && scroller !== docsScroller) {
    scroller.addEventListener('scroll', updateActiveHeading, { passive: true, signal: lifecycle.signal })
  }
  docsScroller = scroller
}

function updateActiveHeading() {
  const nodes = tocHeadings.value
    .map((heading) => document.getElementById(heading.slug))
    .filter((node) => node)

  if (!nodes.length) {
    activeHeading.value = ''
    return
  }

  const scroller = docsScroller
  if (scroller && scroller.scrollTop + scroller.clientHeight >= scroller.scrollHeight - 4) {
    activeHeading.value = nodes[nodes.length - 1].id
    return
  }

  const boundary = scroller ? scroller.getBoundingClientRect().top + 100 : 140
  let current = nodes[0].id
  nodes.forEach((node) => {
    if (node.getBoundingClientRect().top <= boundary) current = node.id
  })
  activeHeading.value = current
}

function onTocClick(event, slug) {
  const target = document.getElementById(slug)
  if (!target) return
  event.preventDefault()
  const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false
  target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' })
  activeHeading.value = slug
  window.history.replaceState({ ...(window.history.state || {}) }, '', `#${slug}`)
}

async function loadLayui() {
  try {
    const module = await import('layui/dist/layui.js')
    if (disposed) return
    layuiApi = window.layui || module?.default || null

    if (layuiApi?.use) {
      await Promise.race([
        new Promise((resolve) => layuiApi.use(['element', 'layer', 'util'], resolve)),
        new Promise((resolve) => {
          layuiLoadTimer = window.setTimeout(resolve, 800)
        }),
      ])
      if (disposed) return
      window.clearTimeout(layuiLoadTimer)
      layuiLoadTimer = null
    }
  } catch {
    if (!disposed) layuiApi = null
  }
}

function renderLayuiNav() {
  if (!layuiApi?.element) return
  document.querySelectorAll('.mytsa-nav-tree .layui-nav-more, .mytsa-nav-tree .layui-nav-bar').forEach((node) => node.remove())
}

function toast(message) {
  if (toastTimer) {
    window.clearTimeout(toastTimer)
    toastTimer = null
  }
  document.querySelector('.docs-toast')?.remove()

  const element = document.createElement('div')
  element.className = 'docs-toast'
  element.setAttribute('role', 'status')
  element.setAttribute('aria-live', 'polite')
  element.textContent = message
  document.body.appendChild(element)
  toastTimer = window.setTimeout(() => {
    element.remove()
    toastTimer = null
  }, 1200)
}

const FOCUSABLE_SELECTOR = [
  'a[href]',
  'button:not([disabled])',
  'input:not([disabled]):not([type="hidden"])',
  'select:not([disabled])',
  'textarea:not([disabled])',
  '[tabindex]:not([tabindex="-1"])',
].join(',')

function focusableElements(root) {
  if (!root) return []

  return [...root.querySelectorAll(FOCUSABLE_SELECTOR)]
    .filter((element) => element.getClientRects().length > 0)
}

function createLayerController(type, rawClose, root = null) {
  const previousFocus = document.activeElement
  const dialogRoot = root?.querySelector ? root : root?.[0] ?? null
  let closed = false

  const finish = (shouldClose) => {
    if (closed) return
    closed = true
    if (activeLayer?.close === close) activeLayer = null
    if (shouldClose) rawClose?.()
    if (previousFocus && typeof previousFocus.focus === 'function' && document.contains(previousFocus)) {
      previousFocus.focus()
    }
  }

  const close = () => finish(true)
  const end = () => finish(false)
  activeLayer = { type, close, end }

  if (dialogRoot) {
    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Tab' || activeLayer?.close !== close) return

      const focusable = focusableElements(dialogRoot)
      if (!focusable.length) return

      const first = focusable[0]
      const last = focusable[focusable.length - 1]
      const current = document.activeElement

      if (event.shiftKey && (current === first || !dialogRoot.contains(current))) {
        event.preventDefault()
        last.focus()
      } else if (!event.shiftKey && (current === last || !dialogRoot.contains(current))) {
        event.preventDefault()
        first.focus()
      }
    }, { signal: lifecycle.signal })

    scheduleFrame(() => {
      const target = dialogRoot.querySelector('[autofocus]') ?? focusableElements(dialogRoot)[0]
      target?.focus()
    })
  }

  return { close, end }
}

function bindLayerContent(layero, selector, callback, close) {
  const root = layero?.querySelector ? layero : layero?.[0]
  if (root?.querySelector(selector)) callback(root, close)
}

function openFallbackModal(html, type, onReady) {
  const overlay = document.createElement('div')
  overlay.className = 'docs-fallback-overlay'
  overlay.innerHTML = html
  document.body.appendChild(overlay)

  const { close } = createLayerController(type, () => overlay.remove(), overlay)
  overlay.addEventListener(
    'click',
    (event) => {
      if (event.target === overlay) close()
    },
    { signal: lifecycle.signal },
  )
  onReady(overlay, close)
}

function bindSearch(root, close) {
  const input = root.querySelector('#docs-search-input')
  const list = root.querySelector('#docs-search-results')
  const status = root.querySelector('#docs-search-status')
  if (!input || !list) return

  let activeIndex = -1
  let debounceTimer = null

  const refresh = () => {
    activeIndex = -1
    renderSearchResults(input.value, list, { input, status })
  }
  const scheduleRefresh = () => {
    window.clearTimeout(debounceTimer)
    debounceTimer = window.setTimeout(() => {
      if (disposed || !document.contains(list)) return
      refresh()
    }, 120)
  }

  refresh()
  loadSearchItems().then(() => {
    if (disposed || !document.contains(list)) return
    refresh()
  })

  input.addEventListener('input', scheduleRefresh, { signal: lifecycle.signal })
  input.addEventListener(
    'keydown',
    (event) => {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault()
        const links = list.querySelectorAll('a[data-link]')
        if (!links.length) return
        const step = event.key === 'ArrowDown' ? 1 : -1
        const base = activeIndex < 0 ? (step > 0 ? -1 : links.length) : activeIndex
        activeIndex = setActiveSearchResult(input, list, base + step)
        return
      }
      if (event.key === 'Enter') {
        if (!list.querySelector('a[data-link]')) return
        event.preventDefault()
        if (activeIndex < 0) activeIndex = setActiveSearchResult(input, list, 0)
        list.querySelectorAll('a[data-link]')[activeIndex]?.click()
      }
    },
    { signal: lifecycle.signal },
  )
  list.addEventListener(
    'click',
    (event) => {
      const link = event.target.closest('a[data-link]')
      if (!link) return
      window.clearTimeout(debounceTimer)
      close()
    },
    { signal: lifecycle.signal },
  )

  scheduleFrame(() => {
    if (document.contains(input)) input.focus()
  })
}

function bindSettings(root) {
  const markActive = () => {
    root.querySelectorAll('[data-mode]').forEach((button) => {
      button.classList.toggle('layui-this', button.dataset.mode === (dark.value ? 'dark' : 'light'))
    })
    root.querySelectorAll('[data-color]').forEach((button) => {
      button.classList.toggle('layui-this', button.dataset.color === activeColor.value)
    })
  }

  root.querySelectorAll('[data-mode]').forEach((button) => {
    button.addEventListener(
      'click',
      () => {
        const next = button.dataset.mode === 'dark'
        if (next !== dark.value) toggleTheme()
        markActive()
      },
      { signal: lifecycle.signal },
    )
  })

  root.querySelectorAll('[data-color]').forEach((button) => {
    button.addEventListener(
      'click',
      () => {
        applyColor(button.dataset.color)
        markActive()
        toast('已切换配色')
      },
      { signal: lifecycle.signal },
    )
  })

  markActive()
}

function openSearch() {
  if (activeLayer) closeActiveLayer()

  const html = `
    <div class="docs-search-layer" role="dialog" aria-modal="true" aria-label="搜索文档">
      <input id="docs-search-input" type="search" role="combobox" aria-expanded="false" aria-controls="docs-search-results" aria-autocomplete="list" placeholder="搜索文档…" autocomplete="off" aria-label="搜索文档">
      <p id="docs-search-status" class="docs-search-status" role="status" aria-live="polite"></p>
      <div id="docs-search-results" class="docs-search-results" role="listbox" aria-label="搜索结果"></div>
    </div>
  `

  if (layuiApi?.layer) {
    let controller = null
    layuiApi.layer.open({
      type: 1,
      title: false,
      closeBtn: 1,
      shadeClose: true,
      scrollbar: false,
      area: ['640px', 'auto'],
      content: html,
      success(layero, index) {
        if (disposed) return
        controller = createLayerController('search', () => layuiApi?.layer?.close(index), layero)
        bindLayerContent(layero, '#docs-search-input', bindSearch, controller.close)
      },
      end() {
        controller?.end()
        if (activeLayer?.type === 'search' && !controller) activeLayer = null
      },
    })
    return
  }

  openFallbackModal(html, 'search', bindSearch)
}

function openSettings() {
  if (activeLayer) closeActiveLayer()

  const swatches = colorSchemes
    .map(
      (scheme) => `
        <button type="button" data-color="${escapeHtml(scheme.id)}" title="${escapeHtml(scheme.label)}">
          <span class="docs-color-chip${isLightColor(scheme.accent) ? ' docs-color-chip-light' : ''}" style="background:${scheme.accent}">${escapeHtml(scheme.label)}</span>
        </button>
      `,
    )
    .join('')

  const html = `
    <div class="docs-settings-layer" role="dialog" aria-modal="true" aria-label="主题设置">
      <div class="docs-settings-section">
        <strong>显示模式</strong>
        <div class="docs-mode-switch">
          <button type="button" data-mode="light">
            <span class="docs-mode-chip docs-mode-light">浅色</span>
          </button>
          <button type="button" data-mode="dark">
            <span class="docs-mode-chip docs-mode-dark">深色</span>
          </button>
        </div>
      </div>
      <div class="docs-settings-section">
        <strong>主题配色</strong>
        <div class="docs-color-grid">${swatches}</div>
      </div>
    </div>
  `

  if (layuiApi?.layer) {
    let controller = null
    layuiApi.layer.open({
      type: 1,
      title: false,
      closeBtn: 0,
      skin: 'docs-settings-skin',
      area: ['280px', '100%'],
      offset: 'rt',
      anim: 'slideLeft',
      shadeClose: true,
      scrollbar: false,
      content: html,
      success(layero, index) {
        if (disposed) return
        controller = createLayerController('settings', () => layuiApi?.layer?.close(index), layero)
        bindLayerContent(layero, '.docs-settings-layer', bindSettings, controller.close)
      },
      end() {
        controller?.end()
        if (activeLayer?.type === 'settings' && !controller) activeLayer = null
      },
    })
    return
  }

  openFallbackModal(html, 'settings', bindSettings)
}

async function copyText(text) {
  if (navigator.clipboard?.writeText) {
    try {
      await navigator.clipboard.writeText(text)
      return true
    } catch {
      // Fall back to execCommand below.
    }
  }

  const textarea = document.createElement('textarea')
  textarea.value = text
  textarea.style.position = 'fixed'
  textarea.style.opacity = '0'
  document.body.appendChild(textarea)
  textarea.select()
  const copied = document.execCommand('copy')
  textarea.remove()
  return copied
}

function setCopyReset(button) {
  const previous = copyResetTimers.get(button)
  if (previous) {
    window.clearTimeout(previous)
    copyTimerIds.delete(previous)
  }
  const id = window.setTimeout(() => {
    copyTimerIds.delete(id)
    copyResetTimers.delete(button)
    button.textContent = '复制'
    button.disabled = false
  }, 1500)
  copyResetTimers.set(button, id)
  copyTimerIds.add(id)
}

function enhanceCodeBlocks() {
  document.querySelectorAll('.vp-doc div[class*="language-"]').forEach((block) => {
    if (block.querySelector('.docs-copy-btn')) return

    const button = document.createElement('button')
    button.type = 'button'
    button.className = 'docs-copy-btn'
    button.textContent = '复制'
    button.setAttribute('aria-label', '复制代码')
    button.setAttribute('aria-live', 'polite')

    button.addEventListener(
      'click',
      async () => {
        const previous = copyResetTimers.get(button)
        if (previous) {
          window.clearTimeout(previous)
          copyTimerIds.delete(previous)
          copyResetTimers.delete(button)
        }
        button.disabled = true
        const code = block.querySelector('pre code')?.innerText ?? block.innerText
        try {
          const copied = await copyText(code)
          if (!copied) {
            const builtin = block.querySelector('.copy')
            if (builtin) builtin.click()
            else throw new Error('copy failed')
          }
          button.textContent = '已复制'
          toast('已复制')
        } catch {
          button.textContent = '复制失败'
          toast('复制失败')
        }
        setCopyReset(button)
      },
      { signal: lifecycle.signal },
    )

    block.appendChild(button)
  })
}

function applyDocsEnhancements() {
  document.querySelectorAll('.vp-doc table').forEach((table) => {
    table.classList.add('layui-table')
    if (!table.closest('.docs-table-scroll')) {
      const wrapper = document.createElement('div')
      wrapper.className = 'docs-table-scroll'
      table.parentNode.insertBefore(wrapper, table)
      wrapper.appendChild(table)
    }
  })

  enhanceCodeBlocks()
}

function onKeydown(event) {
  if (event.key === 'Escape') {
    if (activeLayer) {
      event.preventDefault()
      closeActiveLayer()
    } else if (mobileSidebarOpen.value) {
      event.preventDefault()
      toggleSidebar()
    }

    return
  }

  const target = event.target
  const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(target?.tagName) || target?.isContentEditable

  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
    event.preventDefault()
    openSearch()
  } else if (event.key === '/' && !isTyping) {
    event.preventDefault()
    openSearch()
  }
}

function sendFeedback(value) {
  feedback.value = value
  const title = `[文档反馈] ${page.value?.title || currentPath.value}`
  const body = [
    `页面：${currentPath.value}`,
    `反馈：${value === 'yes' ? 'yes' : 'no'}`,
    '',
    '补充说明：',
  ].join('\n')
  const url = `https://github.com/initearth/think-enums/issues/new?title=${encodeURIComponent(title)}&body=${encodeURIComponent(body)}`
  const opened = window.open(url, '_blank', 'noopener,noreferrer')
  if (!opened) toast('请手动打开 GitHub Issues 页面提交反馈')
}

onMounted(async () => {
  themeQuery = window.matchMedia?.('(prefers-color-scheme: dark)') ?? null
  initTheme()
  themeQuery?.addEventListener?.('change', syncSystemTheme)
  mobileQuery = window.matchMedia?.('(max-width: 768px)') ?? null
  syncSidebarForViewport()
  mobileQuery?.addEventListener?.('change', syncSidebarForViewport)
  refreshDocsScroller()
  applyDocsEnhancements()
  collectHeadings()
  updateActiveHeading()
  window.addEventListener('scroll', updateActiveHeading, { passive: true, signal: lifecycle.signal })
  window.addEventListener('keydown', onKeydown, { signal: lifecycle.signal })

  await loadLayui()
  if (disposed) return
  renderLayuiNav()
  applyDocsEnhancements()
  collectHeadings()
  updateActiveHeading()
})

onBeforeUnmount(() => {
  disposed = true
  lifecycle.abort()
  closeActiveLayer()
  cancelFrames()
  window.clearTimeout(sideToggleTimer)
  window.clearTimeout(layuiLoadTimer)
  window.clearTimeout(toastTimer)
  copyTimerIds.forEach((id) => window.clearTimeout(id))
  copyTimerIds.clear()
  document.querySelector('.docs-toast')?.remove()
  themeQuery?.removeEventListener?.('change', syncSystemTheme)
  themeQuery = null
  mobileQuery?.removeEventListener?.('change', syncSidebarForViewport)
  mobileQuery = null
  sidebarReturnFocus = null
  window.removeEventListener('scroll', updateActiveHeading)
  docsScroller?.removeEventListener('scroll', updateActiveHeading)
  window.removeEventListener('keydown', onKeydown)
})

watch(
  currentPath,
  () => {
    if (disposed) return
    feedback.value = ''
    nextTick(() => {
      if (disposed) return
      scheduleFrame(() => {
        if (disposed) return
        refreshDocsScroller()
        if (docsScroller) docsScroller.scrollTop = 0
        renderLayuiNav()
        applyDocsEnhancements()
        collectHeadings()
        updateActiveHeading()
      })
    })
  },
)
</script>

<template>
  <div
    class="layui-layout layui-layout-admin mytsa-admin docs-layout"
    :class="{ 'mytsa-mini': sideCollapsed }"
  >
    <a
      class="docs-skip-link"
      href="#docs-main"
    >跳到正文</a>

    <div
      class="layui-header docs-header"
      :inert="mobileSidebarOpen"
    >
      <ul class="layui-nav layui-layout-left docs-header-left">
        <li
          class="layui-nav-item"
          lay-unselect
        >
          <button
            type="button"
            class="layui-icon docs-collapse-link"
            :class="sideCollapsed ? 'layui-icon-spread-left' : 'layui-icon-shrink-right'"
            :aria-label="sideCollapsed ? '展开左侧菜单' : '折叠左侧菜单'"
            :aria-expanded="String(!sideCollapsed)"
            aria-controls="side"
            @click="toggleSidebar($event)"
          />
        </li>
        <li
          class="layui-nav-item layui-hide-xs"
          lay-unselect
        >
          <button
            type="button"
            class="layui-icon layui-icon-refresh-1"
            title="刷新"
            aria-label="刷新页面"
            @click="refreshPage"
          />
        </li>
        <li class="layui-nav-item layui-hide-xs">
          <button
            class="docs-header-btn docs-search-trigger"
            type="button"
            aria-label="搜索文档"
            @click="openSearch"
          >
            <i class="layui-icon layui-icon-search" />
            <span>搜索文档</span>
            <kbd>Ctrl K</kbd>
          </button>
        </li>
      </ul>

      <ul class="layui-nav layui-layout-right docs-header-right">
        <li class="layui-nav-item layui-hide-xs">
          <a
            :href="withBase('/')"
            :class="{ 'layui-this': currentPath === '/' }"
            :aria-current="currentPath === '/' ? 'page' : undefined"
          >文档首页</a>
        </li>
        <li class="layui-nav-item layui-hide-xs">
          <a
            :href="withBase('/guide/quickstart')"
            :class="{ 'layui-this': currentPath === '/guide/quickstart' }"
            :aria-current="currentPath === '/guide/quickstart' ? 'page' : undefined"
          >快速开始</a>
        </li>
        <li class="layui-nav-item layui-hide-xs">
          <a
            :href="withBase('/api/')"
            :class="{ 'layui-this': currentPath.startsWith('/api/') }"
            :aria-current="currentPath.startsWith('/api/') ? 'page' : undefined"
          >API 总览</a>
        </li>
        <li class="layui-nav-item layui-hide-xs">
          <a
            :href="withBase('/changelog')"
            :class="{ 'layui-this': currentPath === '/changelog' }"
            :aria-current="currentPath === '/changelog' ? 'page' : undefined"
          >版本说明</a>
        </li>
        <li class="layui-nav-item">
          <button
            class="docs-header-btn docs-theme-toggle"
            type="button"
            :aria-label="dark ? '切换亮色模式' : '切换暗色模式'"
            @click="toggleTheme"
          >
            <i
              class="layui-icon"
              :class="dark ? 'layui-icon-light' : 'layui-icon-moon'"
            />
          </button>
        </li>
        <li class="layui-nav-item layui-show-sm-inline-block layui-hide-xs">
          <a
            href="https://github.com/initearth/think-enums"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="GitHub 仓库"
          >
            <svg
              viewBox="0 0 16 16"
              aria-hidden="true"
            >
              <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82A7.6 7.6 0 0 1 8 4.92c.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A7.995 7.995 0 0 0 16 8c0-4.42-3.58-8-8-8z" />
            </svg>
          </a>
        </li>
        <li
          class="layui-nav-item"
          lay-unselect
        >
          <button
            class="docs-header-btn"
            type="button"
            aria-label="主题设置"
            title="主题设置"
            @click="openSettings"
          >
            <i class="layui-icon layui-icon-set" />
          </button>
        </li>
      </ul>
    </div>

    <div class="layui-side docs-side">
      <div class="layui-side-scroll">
        <div
          class="layui-logo docs-side-logo"
          title="返回文档首页"
        >
          <a :href="withBase('/')">
            <img
              class="logo"
              :src="withBase(siteLogo)"
              alt=""
            >
            <span class="title">think-enums</span>
          </a>
        </div>

        <div id="side">
          <ul
            lay-filter="docs-sidebar"
            class="layui-nav arrow mytsa-menu layui-nav-tree mytsa-nav-tree"
          >
            <li
              v-for="(group, index) in sidebarGroups"
              :key="group.text"
              class="layui-nav-item"
              :class="{
                'layui-nav-itemed': isGroupExpanded(group),
                'layui-this': !group.items?.length && isActive(group.link),
              }"
            >
              <a
                v-if="group.link"
                :href="withBase(group.link)"
                :target="isExternal(group.link) ? '_blank' : undefined"
                :rel="isExternal(group.link) ? 'noopener noreferrer' : undefined"
                :aria-current="isActive(group.link) ? 'page' : undefined"
                @click="onSideGroupClick($event, group)"
              >
                <i
                  class="layui-icon"
                  :class="sideIcon(group.text, index)"
                />
                <span>{{ group.text }}</span>
              </a>
              <button
                v-else
                type="button"
                :aria-expanded="String(isGroupExpanded(group))"
                :aria-controls="group.items?.length ? 'docs-side-group-' + index : undefined"
                @click="onSideGroupClick($event, group)"
              >
                <i
                  class="layui-icon"
                  :class="sideIcon(group.text, index)"
                />
                <span>{{ group.text }}</span>
              </button>
              <dl
                v-if="group.items?.length"
                :id="'docs-side-group-' + index"
                class="layui-nav-child"
              >
                <dd
                  v-for="(item, itemIndex) in group.items"
                  :key="item.text"
                  :class="{
                    'layui-this': item.link && isActive(item.link),
                    'docs-nav-subitem': item.items?.length,
                    'layui-nav-itemed': isSubgroupExpanded(group, item),
                  }"
                >
                  <a
                    v-if="item.link"
                    :href="withBase(item.link)"
                    :target="isExternal(item.link) ? '_blank' : undefined"
                    :rel="isExternal(item.link) ? 'noopener noreferrer' : undefined"
                    :aria-current="isActive(item.link) ? 'page' : undefined"
                    @click="onSideGroupClick($event, item, group)"
                  >{{ item.text }}</a>
                  <button
                    v-else
                    type="button"
                    :aria-expanded="String(isSubgroupExpanded(group, item))"
                    :aria-controls="item.items?.length ? 'docs-side-subgroup-' + index + '-' + itemIndex : undefined"
                    @click="onSideGroupClick($event, item, group)"
                  >
                    {{ item.text }}
                  </button>
                  <dl
                    v-if="item.items?.length"
                    :id="'docs-side-subgroup-' + index + '-' + itemIndex"
                    class="layui-nav-child docs-nav-subchild"
                  >
                    <dd
                      v-for="child in item.items"
                      :key="child.text"
                      :class="{ 'layui-this': child.link && isActive(child.link) }"
                    >
                      <a
                        v-if="child.link"
                        :href="withBase(child.link)"
                        :target="isExternal(child.link) ? '_blank' : undefined"
                        :rel="isExternal(child.link) ? 'noopener noreferrer' : undefined"
                        :aria-current="isActive(child.link) ? 'page' : undefined"
                      >{{ child.text }}</a>
                      <button
                        v-else
                        type="button"
                      >
                        {{ child.text }}
                      </button>
                    </dd>
                  </dl>
                </dd>
              </dl>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div
      class="layui-body docs-body"
      :inert="mobileSidebarOpen"
    >
      <div class="mytsa-tab-page docs-tab-page">
        <div class="layui-tab-item layui-show">
          <div class="docs-body-inner">
            <div
              id="docs-main"
              class="docs-main-column"
              tabindex="-1"
            >
              <div
                class="layui-card docs-content-card"
                :class="{ 'docs-home-shell': isHome }"
              >
                <div class="layui-card-header">
                  文档内容
                  <span class="docs-card-path">{{ currentPath }}</span>
                </div>
                <div
                  class="layui-card-body"
                  :class="{ 'docs-home-body': isHome }"
                >
                  <Home
                    v-if="isHome"
                    :frontmatter="frontmatter"
                    :base="site?.base || '/'"
                    :logo="siteLogo"
                  />
                  <Content
                    v-else
                    class="vp-doc"
                  />
                </div>
              </div>

              <div
                v-if="!isHome"
                class="layui-card docs-feedback-card"
              >
                <div class="layui-card-header">
                  阅读反馈
                </div>
                <div class="layui-card-body">
                  <div class="docs-feedback">
                    <span>这篇文章对你有帮助吗？</span>
                    <button
                      class="layui-btn layui-btn-sm"
                      :class="feedback === 'yes' ? 'layui-btn-normal' : 'layui-btn-primary'"
                      type="button"
                      :aria-pressed="feedback === 'yes'"
                      @click="sendFeedback('yes')"
                    >
                      👍 有帮助
                    </button>
                    <button
                      class="layui-btn layui-btn-sm"
                      :class="feedback === 'no' ? 'layui-btn-normal' : 'layui-btn-primary'"
                      type="button"
                      :aria-pressed="feedback === 'no'"
                      @click="sendFeedback('no')"
                    >
                      👎 需改进
                    </button>
                  </div>
                </div>
              </div>

              <div
                v-if="!isHome && (prevItem || nextItem)"
                class="layui-card docs-nav-card"
              >
                <div class="layui-card-header">
                  页面导航
                </div>
                <div class="layui-card-body">
                  <div class="docs-pager">
                    <a
                      v-if="prevItem"
                      class="layui-card docs-pager-card"
                      :href="withBase(prevItem.link)"
                      :target="isExternal(prevItem.link) ? '_blank' : undefined"
                      :rel="isExternal(prevItem.link) ? 'noopener noreferrer' : undefined"
                    >
                      <span>上一篇</span>
                      <strong>{{ prevItem.text }}</strong>
                    </a>
                    <a
                      v-if="nextItem"
                      class="layui-card docs-pager-card docs-pager-next"
                      :href="withBase(nextItem.link)"
                      :target="isExternal(nextItem.link) ? '_blank' : undefined"
                      :rel="isExternal(nextItem.link) ? 'noopener noreferrer' : undefined"
                    >
                      <span>下一篇</span>
                      <strong>{{ nextItem.text }}</strong>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <aside
              v-if="!isHome && tocHeadings.length"
              class="layui-card docs-toc-card"
            >
              <div class="layui-card-header">
                本页目录
              </div>
              <div class="layui-card-body">
                <nav class="docs-toc-nav">
                  <a
                    v-for="heading in tocHeadings"
                    :key="heading.slug"
                    :href="'#' + heading.slug"
                    :class="{ active: activeHeading === heading.slug, 'docs-toc-level-3': heading.level === 3 }"
                    @click="onTocClick($event, heading.slug)"
                  >
                    {{ heading.title }}
                  </a>
                </nav>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
