<script setup>
import { computed, getCurrentInstance, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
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

function withBase(path = '') {
  if (/^(https?:)?\/\//.test(path)) return path
  const base = site.value?.base || '/'
  if (path.startsWith(base)) return path
  return `${base.replace(/\/$/, '')}/${path.replace(/^\//, '')}` || '/'
}

const isHome = computed(() => frontmatter.value.layout === 'home')
const feedback = ref('')
const dark = ref(false)
const sideCollapsed = ref(false)
const activeHeading = ref('')
const tocHeadings = ref([])
const activeColor = ref('default')

// 与 MyTSA 的 8 组配色保持一致，可在设置面板中切换并持久化。
const colorSchemes = [
  { id: 'default', label: '默认', accent: '#16baaa', side: '#23292e', logo: '#23292e', shades: ['#e8f7f5', '#a3e4dc', '#16baaa', '#0f8f83', '#09645c'] },
  { id: 'red', label: '红', accent: '#f5222d', side: '#4a1c1e', logo: '#f5222d', shades: ['#fdecec', '#f8b4b4', '#f5222d', '#b71c1c', '#7a1010'] },
  { id: 'orange', label: '橙', accent: '#ffb800', side: '#45350c', logo: '#ffb800', shades: ['#fff8e6', '#ffdb80', '#ffb800', '#cc9300', '#996e00'] },
  { id: 'yellow', label: '黄', accent: '#fadb14', side: '#473f15', logo: '#fadb14', shades: ['#fffbe6', '#fff08a', '#fadb14', '#b89e00', '#7a6700'] },
  { id: 'green', label: '绿', accent: '#16baaa', side: '#10413c', logo: '#16baaa', shades: ['#e8f7f5', '#a3e4dc', '#16baaa', '#0f8f83', '#09645c'] },
  { id: 'blue', label: '蓝', accent: '#1e9fff', side: '#0e2d43', logo: '#1e9fff', shades: ['#ecf5ff', '#a3c9f7', '#1e9fff', '#1677cc', '#0f5496'] },
  { id: 'indigo', label: '靛', accent: '#3f51b5', side: '#1b2041', logo: '#3f51b5', shades: ['#e8eaf6', '#9fa8da', '#3f51b5', '#283593', '#151b54'] },
  { id: 'purple', label: '紫', accent: '#a233c6', side: '#3b1547', logo: '#a233c6', shades: ['#f6ecfb', '#d3a0e6', '#a233c6', '#7d2799', '#5a1d70'] },
]

const currentPath = computed(() => {
  const relative = (page.value?.relativePath || 'index.md').replace(/\\/g, '/').replace(/\.md$/, '')
  if (relative === 'index' || relative === 'README') return '/'
  if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`
  return `/${relative}`
})

let layuiApi = null

const htmlEntities = {
  '&': '&amp;',
  '<': '&lt;',
  '>': '&gt;',
  '"': '&quot;',
  "'": '&#39;',
}

function escapeHtml(value = '') {
  return String(value).replace(/[&<>"']/g, (character) => htmlEntities[character])
}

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

  const path = currentPath.value
  const prefix = path.startsWith('/api/') ? '/api/' : path.startsWith('/guide/') ? '/guide/' : ''
  return sidebar[prefix] ?? Object.values(sidebar)[0] ?? []
})

const sideGroupIcons = ['layui-icon-home', 'layui-icon-component', 'layui-icon-util', 'layui-icon-app']

function groupIcon(index = 0) {
  return sideGroupIcons[index % sideGroupIcons.length]
}

const searchItems = computed(() => {
  const items = [
    { text: '文档首页', link: '/' },
    { text: '版本说明', link: '/changelog' },
  ]
  return items.concat(collectLinks(site.value?.themeConfig?.sidebar ?? {}))
})

const currentLinks = computed(() => collectLinks(sidebarGroups.value))

const prevItem = computed(() => {
  const index = currentLinks.value.findIndex((item) => item.link === currentPath.value)
  return index > 0 ? currentLinks.value[index - 1] : null
})

const nextItem = computed(() => {
  const index = currentLinks.value.findIndex((item) => item.link === currentPath.value)
  return index >= 0 ? currentLinks.value[index + 1] : null
})

const breadcrumb = computed(() => {
  const parts = [{ text: '文档首页', link: '/' }]
  const path = currentPath.value

  if (path.startsWith('/guide/')) parts.push({ text: '指南', link: '/guide/' })
  else if (path.startsWith('/api/')) parts.push({ text: 'API', link: '/api/' })
  else if (path === '/changelog' || path === '/changelog.html') {
    parts.push({ text: '版本说明', link: '/changelog' })
  }

  if (page.value?.title && path !== '/') {
    parts.push({ text: page.value.title, link: path })
  }

  return parts
})

function collectHeadings() {
  tocHeadings.value = Array.from(document.querySelectorAll('.docs-content-card .vp-doc h2, .docs-content-card .vp-doc h3')).map((element) => ({
    slug: element.id,
    title: element.textContent.replace(/#/g, '').trim(),
    level: Number(element.tagName.slice(1)),
  }))
}

function isActive(link = '') {
  const path = currentPath.value
  return path === link || (link !== '/' && path.startsWith(`${link}/`))
}

function groupHasActive(group) {
  return (group.items ?? []).some((item) => isActive(item.link) || (item.items ?? []).some((child) => isActive(child.link)))
}

const activeGroupText = computed(() => {
  return sidebarGroups.value.find((group) => groupHasActive(group))?.text || '文档中心'
})

const lastUpdated = computed(() => {
  const value = page.value?.lastUpdated
  if (!value) return '—'
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return String(value)
  return date.toLocaleDateString('zh-CN', { year: 'numeric', month: '2-digit', day: '2-digit' })
})

const statColors = ['layui-font-green', 'layui-font-blue', 'layui-font-orange', 'layui-font-red']

const docStats = computed(() => [
  { label: '当前页面', value: page.value?.title || '文档首页', color: 'layui-font-green' },
  { label: '所属分组', value: activeGroupText.value, color: 'layui-font-blue' },
  { label: '最近更新', value: lastUpdated.value, color: 'layui-font-orange' },
  { label: '当前版本', value: 'v1.0.0', color: 'layui-font-red' },
])

const overviewStats = computed(() => {
  if (!isHome.value) return docStats.value
  return (frontmatter.value.status ?? []).map((item, index) => ({
    label: item.label,
    value: item.value,
    color: statColors[index % statColors.length],
  }))
})

function updateActiveHeading() {
  const nodes = tocHeadings.value
    .map((heading) => document.getElementById(heading.slug))
    .filter((node) => node)

  if (!nodes.length) {
    activeHeading.value = ''
    return
  }

  let current = nodes[0].id
  nodes.forEach((node) => {
    if (node.getBoundingClientRect().top <= 140) current = node.id
  })
  activeHeading.value = current
}

async function loadLayui() {
  try {
    const module = await import('layui/dist/layui.js')
    layuiApi = window.layui || module?.default || null

    if (layuiApi?.use) {
      await Promise.race([
        new Promise((resolve) => layuiApi.use(['element', 'layer', 'util'], resolve)),
        new Promise((resolve) => window.setTimeout(resolve, 800)),
      ])
    }
  } catch {
    layuiApi = null
  }
}

function renderLayuiNav() {
  if (!layuiApi?.element?.render) return

  layuiApi.element.render('nav')
  layuiApi.element.render('breadcrumb')

  document.querySelectorAll('.docs-side .layui-nav-item').forEach((item) => {
    if (item.querySelector('dd.layui-this')) item.classList.add('layui-nav-itemed')
  })
}

function applyColor(id, persist = true) {
  activeColor.value = colorSchemes.some((item) => item.id === id) ? id : 'default'
  const scheme = colorSchemes.find((item) => item.id === activeColor.value)
  const isDark = dark.value
  const vars = isDark
    ? {
        '--docs-accent': scheme.accent,
        '--docs-side-bg': scheme.side,
        '--docs-logo-bg': scheme.side,
        '--docs-header-bg': '#232324',
        '--docs-tab-bg': '#232324',
        '--docs-header-text': 'rgba(255, 255, 255, 0.8)',
        '--docs-tab-text': 'rgba(255, 255, 255, 0.8)',
      }
    : {
        '--docs-accent': scheme.accent,
        '--docs-side-bg': scheme.side,
        '--docs-logo-bg': scheme.logo,
        '--docs-header-bg': scheme.id === 'default' ? '#fafafa' : scheme.shades[3],
        '--docs-header-text': scheme.id === 'default' ? '#000000' : '#ffffff',
        '--docs-tab-bg': scheme.shades[0],
        '--docs-tab-text': '#000000',
      }

  vars['--vp-c-brand-1'] = isDark ? scheme.accent : scheme.shades[3]
  vars['--vp-c-brand-2'] = scheme.shades[4]
  vars['--vp-c-brand-3'] = scheme.accent
  vars['--vp-c-brand-soft'] = `${scheme.accent}1f`

  Object.entries(vars).forEach(([name, value]) => document.documentElement.style.setProperty(name, value))
  if (persist) window.localStorage.setItem('docs-color', activeColor.value)
}

function applyTheme(value) {
  dark.value = value
  document.documentElement.classList.toggle('dark', dark.value)
  const meta = document.querySelector('meta[name="theme-color"]')
  if (meta) meta.setAttribute('content', dark.value ? '#17171a' : '#ffffff')
  applyColor(activeColor.value, false)
}

function initTheme() {
  activeColor.value = window.localStorage.getItem('docs-color') || 'default'
  applyTheme(window.localStorage.getItem('docs-theme') === 'dark')
}

function toggleTheme() {
  applyTheme(!dark.value)
  window.localStorage.setItem('docs-theme', dark.value ? 'dark' : 'light')
}

function toggleSidebar() {
  sideCollapsed.value = !sideCollapsed.value
}

function refreshPage() {
  window.location.reload()
}

function goBack() {
  window.history.back()
}

function goForward() {
  window.history.forward()
}

function toast(message) {
  if (layuiApi?.layer?.msg) {
    layuiApi.layer.msg(message, { time: 1200, offset: 20 })
    return
  }

  const element = document.createElement('div')
  element.className = 'docs-toast'
  element.textContent = message
  document.body.appendChild(element)
  window.setTimeout(() => element.remove(), 1200)
}

function renderSearchResults(keyword, listElement) {
  const normalized = keyword.trim().toLowerCase()
  const items = searchItems.value
    .filter((item) => {
      if (!normalized) return true
      return item.text.toLowerCase().includes(normalized) || item.link.toLowerCase().includes(normalized)
    })
    .slice(0, 12)

  listElement.innerHTML = items.length
    ? items
        .map(
          (item) => `
            <button type="button" data-link="${escapeHtml(item.link)}">
              <span>${escapeHtml(item.text)}</span>
              <code>${escapeHtml(item.link)}</code>
            </button>
          `,
        )
        .join('')
    : '<p class="docs-search-empty">没有找到匹配页面</p>'
}

function bindSearch(root, close) {
  const input = root.querySelector('#docs-search-input')
  const list = root.querySelector('#docs-search-results')
  if (!input || !list) return

  renderSearchResults('', list)

  input.addEventListener('input', () => renderSearchResults(input.value, list))
  input.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') close()
  })

  list.addEventListener('click', (event) => {
    const button = event.target.closest('[data-link]')
    if (!button) return
    close()
    window.location.href = withBase(button.dataset.link)
  })

  window.requestAnimationFrame(() => input.focus())
}

function openFallbackModal(html, onReady) {
  const overlay = document.createElement('div')
  overlay.className = 'docs-fallback-overlay'
  overlay.innerHTML = html
  document.body.appendChild(overlay)

  const close = () => overlay.remove()
  overlay.addEventListener('click', (event) => {
    if (event.target === overlay) close()
  })

  onReady(overlay, close)
}

function bindLayerContent(index, selector, callback, attempts = 10) {
  const layers = document.querySelectorAll('.layui-layer')
  const root = layers[layers.length - 1]

  if (root?.querySelector(selector)) {
    callback(root, () => layuiApi.layer.close(index))
    return
  }

  if (attempts > 0) {
    window.setTimeout(() => bindLayerContent(index, selector, callback, attempts - 1), 50)
  }
}

function openSearch() {
  const html = `
    <div class="docs-search-layer">
      <input id="docs-search-input" type="search" placeholder="搜索文档…" autocomplete="off" aria-label="搜索文档">
      <div id="docs-search-results" class="docs-search-results"></div>
    </div>
  `

  if (layuiApi?.layer) {
    const index = layuiApi.layer.open({
      type: 1,
      title: false,
      closeBtn: 0,
      shadeClose: true,
      scrollbar: false,
      area: ['640px', 'auto'],
      content: html,
    })
    bindLayerContent(index, '#docs-search-input', bindSearch)
    return
  }

  openFallbackModal(html, bindSearch)
}

function bindDrawerLinks(root, close) {
  root.querySelectorAll('[data-link]').forEach((button) => {
    button.addEventListener('click', () => {
      close()
      window.location.href = withBase(button.dataset.link)
    })
  })
}

function openMobileMenu() {
  const links = searchItems.value
    .map(
      (item) => `
        <button type="button" data-link="${escapeHtml(item.link)}">
          <span>${escapeHtml(item.text)}</span>
          <code>${escapeHtml(item.link)}</code>
        </button>
      `,
    )
    .join('')

  const html = `<div class="docs-mobile-drawer"><strong>文档目录</strong>${links}</div>`

  if (layuiApi?.layer) {
    const index = layuiApi.layer.open({
      type: 1,
      title: false,
      closeBtn: 0,
      shadeClose: true,
      scrollbar: false,
      offset: 'l',
      area: ['280px', '100%'],
      content: html,
    })
    bindLayerContent(index, '.docs-mobile-drawer', bindDrawerLinks)
    return
  }

  openFallbackModal(html, bindDrawerLinks)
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
    button.addEventListener('click', () => {
      const next = button.dataset.mode === 'dark'
      if (next !== dark.value) toggleTheme()
      markActive()
    })
  })

  root.querySelectorAll('[data-color]').forEach((button) => {
    button.addEventListener('click', () => {
      applyColor(button.dataset.color)
      markActive()
      toast('已切换配色')
    })
  })

  markActive()
}

function openSettings() {
  const swatches = colorSchemes
    .map(
      (scheme) => `
        <button type="button" data-color="${escapeHtml(scheme.id)}" title="${escapeHtml(scheme.label)}">
          <span class="docs-color-chip" style="background:${scheme.accent}"></span>
          <span>${escapeHtml(scheme.label)}</span>
        </button>
      `,
    )
    .join('')

  const html = `
    <div class="docs-settings-layer">
      <div class="docs-settings-section">
        <strong>显示模式</strong>
        <div class="docs-mode-switch">
          <button type="button" data-mode="light">浅色</button>
          <button type="button" data-mode="dark">深色</button>
        </div>
      </div>
      <div class="docs-settings-section">
        <strong>主题配色</strong>
        <div class="docs-color-grid">${swatches}</div>
      </div>
    </div>
  `

  if (layuiApi?.layer) {
    const index = layuiApi.layer.open({
      type: 1,
      title: '主题设置',
      area: ['280px', '100%'],
      offset: 'rt',
      anim: 'slideLeft',
      shadeClose: true,
      scrollbar: false,
      content: html,
    })
    bindLayerContent(index, '.docs-settings-layer', bindSettings)
    return
  }

  openFallbackModal(html, bindSettings)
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

function enhanceCodeBlocks() {
  document.querySelectorAll('.vp-doc div[class*="language-"]').forEach((block) => {
    if (block.querySelector('.docs-copy-btn')) return

    const button = document.createElement('button')
    button.type = 'button'
    button.className = 'docs-copy-btn'
    button.textContent = '复制'

    button.addEventListener('click', async () => {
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
        toast('复制失败')
      }
      window.setTimeout(() => {
        button.textContent = '复制'
      }, 1500)
    })

    block.appendChild(button)
  })
}

function applyDocsEnhancements() {
  document.querySelectorAll('.vp-doc table').forEach((table) => {
    table.classList.add('layui-table')
  })

  enhanceCodeBlocks()
}

function onKeydown(event) {
  const target = event.target
  const isTyping = ['INPUT', 'TEXTAREA'].includes(target?.tagName) || target?.isContentEditable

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
  toast('感谢反馈')
}

onMounted(async () => {
  await loadLayui()
  initTheme()
  if (window.innerWidth <= 768) sideCollapsed.value = true
  renderLayuiNav()
  applyDocsEnhancements()
  collectHeadings()
  updateActiveHeading()
  window.addEventListener('scroll', updateActiveHeading, { passive: true })
  window.addEventListener('keydown', onKeydown)
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', updateActiveHeading)
  window.removeEventListener('keydown', onKeydown)
})

watch(
  currentPath,
  () => {
    feedback.value = ''
    nextTick(() => {
      window.requestAnimationFrame(() => {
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
  <div class="layui-layout layui-layout-admin mytsa-admin docs-layout" :class="{ 'mytsa-mini': sideCollapsed }">
    <div class="layui-header docs-header">
      <div class="layui-logo docs-side-logo" title="返回文档首页">
        <a :href="withBase('/')">
          <i class="layui-icon layui-icon-auz logo"></i>
          <span class="title">think-enums</span>
        </a>
      </div>

      <ul class="layui-nav layui-layout-left docs-header-left">
        <li class="layui-nav-item" lay-unselect>
          <a
            href="javascript:;"
            class="layui-icon docs-collapse-link"
            :class="sideCollapsed ? 'layui-icon-spread-left' : 'layui-icon-shrink-right'"
            :aria-label="sideCollapsed ? '展开左侧菜单' : '折叠左侧菜单'"
            :aria-expanded="String(!sideCollapsed)"
            @click="toggleSidebar"
          ></a>
        </li>
        <li class="layui-nav-item layui-hide-xs" lay-unselect>
          <a href="javascript:;" class="layui-icon layui-icon-refresh-1" title="刷新" aria-label="刷新页面" @click="refreshPage"></a>
        </li>
        <li class="layui-nav-item">
          <button class="docs-header-btn docs-search-trigger" type="button" aria-label="搜索文档" @click="openSearch">
            <i class="layui-icon layui-icon-search"></i>
            <span>搜索文档</span>
            <kbd>Ctrl K</kbd>
          </button>
        </li>
      </ul>

      <ul class="layui-nav layui-layout-right docs-header-right">
          <li class="layui-nav-item"><a :href="withBase('/')" :class="{ 'layui-this': currentPath === '/' }">文档首页</a></li>
          <li class="layui-nav-item"><a :href="withBase('/guide/quickstart')" :class="{ 'layui-this': currentPath === '/guide/quickstart' }">快速开始</a></li>
          <li class="layui-nav-item"><a :href="withBase('/api/')" :class="{ 'layui-this': currentPath.startsWith('/api/') }">API 总览</a></li>
          <li class="layui-nav-item"><a :href="withBase('/changelog')" :class="{ 'layui-this': currentPath === '/changelog' }">版本说明</a></li>
        <li class="layui-nav-item">
          <button class="docs-header-btn" type="button" :aria-label="dark ? '切换亮色模式' : '切换暗色模式'" @click="toggleTheme">
            <i class="layui-icon" :class="dark ? 'layui-icon-light' : 'layui-icon-moon'"></i>
          </button>
        </li>
        <li class="layui-nav-item layui-show-sm-inline-block">
          <a
            href="https://github.com/initearth/think-enums"
            target="_blank"
            rel="noreferrer"
            aria-label="GitHub 仓库"
          >
            <svg viewBox="0 0 16 16" aria-hidden="true">
              <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82A7.6 7.6 0 0 1 8 4.92c.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A7.995 7.995 0 0 0 16 8c0-4.42-3.58-8-8-8z" />
            </svg>
          </a>
        </li>
        <li class="layui-nav-item layui-show-xs-inline-block layui-hide-sm">
          <button class="docs-header-btn" type="button" aria-label="打开文档目录" @click="openMobileMenu">
            <i class="layui-icon layui-icon-spread-left"></i>
          </button>
        </li>
        <li class="layui-nav-item layui-hide-xs" lay-unselect>
          <button class="docs-header-btn" type="button" aria-label="主题设置" title="主题设置" @click="openSettings">
            <i class="layui-icon layui-icon-set"></i>
          </button>
        </li>
      </ul>
    </div>

    <div class="layui-side layui-bg-black docs-side">
      <div class="layui-side-scroll">
        <div id="side">
          <div class="docs-side-heading">文档空间</div>
          <ul lay-filter="docs-sidebar" class="layui-nav arrow mytsa-menu layui-nav-tree mytsa-nav-tree">
            <li class="layui-nav-item" :class="{ 'layui-this': currentPath === '/' }">
              <a :href="withBase('/')">
                <i class="layui-icon layui-icon-home"></i>
                <span>文档首页</span>
              </a>
            </li>
            <li
              v-for="(group, index) in sidebarGroups"
              :key="group.text"
              class="layui-nav-item layui-nav-itemed"
            >
              <a href="javascript:;">
                <i class="layui-icon" :class="groupIcon(index)"></i>
                <span>{{ group.text }}</span>
              </a>
              <dl v-if="group.items?.length" class="layui-nav-child">
                <dd v-for="item in group.items" :key="item.link" :class="{ 'layui-this': isActive(item.link) }">
                  <a :href="withBase(item.link)">{{ item.text }}</a>
                </dd>
              </dl>
            </li>
            <li class="layui-nav-item" :class="{ 'layui-this': currentPath === '/changelog' }">
              <a :href="withBase('/changelog')">
                <i class="layui-icon layui-icon-read"></i>
                <span>版本说明</span>
              </a>
            </li>
          </ul>
        </div>
        <ul class="mytsa-side-links docs-side-links">
          <li>
            <a href="https://github.com/initearth/think-enums" target="_blank" rel="noreferrer">
              <i class="layui-icon layui-icon-github"></i>
              <span>GitHub</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="layui-body docs-body">
      <div class="mytsa-tab-page docs-tab-page">
        <div class="layui-tab-title docs-tab-title">
          <li class="layui-this">
            <span class="mytsa-tab-page-active"></span>
            <span class="title">{{ isHome ? '文档首页' : page?.title || '文档首页' }}</span>
          </li>
        </div>
        <div class="layui-tab-item layui-show">
          <div class="docs-body-inner">
              <div class="layui-card docs-overview-card">
                <div class="layui-card-header">
                  {{ isHome ? '项目概览' : '文档概览' }}
                  <span class="docs-card-subtitle">think-enums documentation</span>
                </div>
                <div class="layui-card-body">
                  <div class="layui-row layui-col-space15">
                    <div v-for="stat in overviewStats" :key="stat.label" class="layui-col-md3 layui-col-xs6">
                      <div class="layui-card docs-stat">
                        <div class="layui-card-body">
                          <div class="layui-font-12 layui-font-gray">{{ stat.label }}</div>
                          <div class="layui-font-24" :class="stat.color">{{ stat.value }}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="layui-card docs-content-card">
                <div class="layui-card-header">
                  文档内容
                  <span class="docs-card-path">{{ currentPath }}</span>
                </div>
                <div class="layui-card-body" :class="{ 'docs-home-body': isHome }">
                  <Home v-if="isHome" :frontmatter="frontmatter" :base="site?.base || '/'" />
                  <template v-else>
                    <nav v-if="tocHeadings.length" class="docs-inline-toc">
                      <span>本页内容</span>
                      <a
                        v-for="heading in tocHeadings"
                        :key="heading.slug"
                        :href="'#' + heading.slug"
                        :class="{ active: activeHeading === heading.slug }"
                      >
                        {{ heading.title }}
                      </a>
                    </nav>
                    <Content class="vp-doc" />
                  </template>
                </div>
              </div>

              <div v-if="!isHome" class="layui-card docs-action-card">
                <div class="layui-card-header">反馈与导航</div>
                <div class="layui-card-body">
                  <div class="docs-feedback">
                    <span>这篇文章对你有帮助吗？</span>
                    <button
                      class="layui-btn layui-btn-sm"
                      :class="feedback === 'yes' ? 'layui-btn-normal' : 'layui-btn-primary'"
                      type="button"
                      @click="sendFeedback('yes')"
                    >
                      👍 有帮助
                    </button>
                    <button
                      class="layui-btn layui-btn-sm"
                      :class="feedback === 'no' ? 'layui-btn-normal' : 'layui-btn-primary'"
                      type="button"
                      @click="sendFeedback('no')"
                    >
                      👎 需改进
                    </button>
                  </div>
                  <div class="docs-pager">
                    <a v-if="prevItem" class="layui-card docs-pager-card" :href="withBase(prevItem.link)">
                      <span>上一篇</span>
                      <strong>{{ prevItem.text }}</strong>
                    </a>
                    <a v-if="nextItem" class="layui-card docs-pager-card docs-pager-next" :href="withBase(nextItem.link)">
                      <span>下一篇</span>
                      <strong>{{ nextItem.text }}</strong>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>
  </div>
</template>
