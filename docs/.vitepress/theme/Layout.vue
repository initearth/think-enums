<script setup>
import { computed, getCurrentInstance, nextTick, onBeforeUnmount, onMounted, watch } from 'vue'
import Home from './Home.vue'
import DocsFeedbackCard from './components/DocsFeedbackCard.vue'
import DocsHeader from './components/DocsHeader.vue'
import DocsPagerCard from './components/DocsPagerCard.vue'
import DocsSidebar from './components/DocsSidebar.vue'
import DocsTocCard from './components/DocsTocCard.vue'
import { useDocsLinks } from './composables/useDocsLinks.js'
import { useAnimationFrames } from './composables/useAnimationFrames.js'
import { useToast } from './composables/useToast.js'
import { useTheme } from './composables/useTheme.js'
import { useLayui } from './composables/useLayui.js'
import { closeActiveLayer, useOverlayLayer } from './composables/useOverlayLayer.js'
import { useSearch } from './composables/useSearch.js'
import { useSettings } from './composables/useSettings.js'
import { useCopyCode } from './composables/useCopyCode.js'
import { useFeedback } from './composables/useFeedback.js'
import { useNavigation } from './composables/useNavigation.js'
import { useToc } from './composables/useToc.js'

// 直接从 app provides 读取 VitePress 数据，避免 Windows 盘符大小写导致
// 从 vitepress 包导入时加载到重复模块实例。
const provides = getCurrentInstance()?.appContext?.provides ?? {}
const vpData = Reflect.ownKeys(provides)
  .map((key) => provides[key])
  .find((item) => item && item.site && item.page && item.frontmatter) ?? {}
const site = vpData.site ?? computed(() => ({}))
const page = vpData.page ?? computed(() => ({}))
const frontmatter = vpData.frontmatter ?? computed(() => ({}))

const { isExternal, withBase } = useDocsLinks(site)
let disposed = false
const lifecycle = new AbortController()
const isDisposed = () => disposed
const { scheduleFrame, cancelFrames } = useAnimationFrames(isDisposed)
const { toast, disposeToast } = useToast()
const theme = useTheme()
const layui = useLayui(isDisposed)
const overlay = useOverlayLayer({ signal: lifecycle.signal, scheduleFrame })
const search = useSearch({
  withBase,
  externalAttrs: (link = '') => (isExternal(link) ? ' target="_blank" rel="noopener noreferrer"' : ''),
  signal: lifecycle.signal,
  scheduleFrame,
  isDisposed,
  overlay,
})
const settings = useSettings({ signal: lifecycle.signal, overlay, theme, toast })
const copy = useCopyCode({ signal: lifecycle.signal, toast })
const navigation = useNavigation({ site, page, scheduleFrame })
const toc = useToc({ signal: lifecycle.signal })
const feedbackState = useFeedback({ page, currentPath: navigation.currentPath, toast })

const isHome = computed(() => frontmatter.value.layout === 'home')
const siteLogo = computed(() => site.value?.themeConfig?.logo || '/logo.svg')

const {
  currentPath,
  sidebarGroups,
  expandedGroups,
  prevItem,
  nextItem,
  sideCollapsed,
  mobileSidebarOpen,
  attachMobileListener,
  toggleSidebar,
  onSideGroupClick,
  refreshPage,
  disposeNavigation,
} = navigation
const { dark, attachSystemListener, detachSystemListener, toggleTheme } = theme
const { feedback, sendFeedback, resetFeedback } = feedbackState
const {
  activeHeading,
  tocHeadings,
  collectHeadings,
  refreshDocsScroller,
  updateActiveHeading,
  onTocClick,
  resetScroller,
  disposeToc,
} = toc
const { openSearch } = search
const { openSettings } = settings
const { applyDocsEnhancements, disposeCopyTimers } = copy
const { loadLayui, renderLayuiNav, getApi, disposeLayui } = layui

function handleOpenSearch() {
  openSearch(getApi())
}

function handleOpenSettings() {
  openSettings(getApi())
}

function handleSidebarClick({ event, item, parent }) {
  onSideGroupClick(event, item, parent)
}

function handleTocNavigate({ event, slug }) {
  onTocClick(event, slug)
}

function onKeydown(event) {
  if (event.key === 'Escape') {
    if (overlay.hasActiveLayer()) {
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
    openSearch(getApi())
  } else if (event.key === '/' && !isTyping) {
    event.preventDefault()
    openSearch(getApi())
  }
}

onMounted(async () => {
  attachSystemListener()
  attachMobileListener()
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
  disposeNavigation()
  disposeCopyTimers()
  disposeToast()
  detachSystemListener()
  disposeToc()
  disposeLayui()
  window.removeEventListener('scroll', updateActiveHeading)
  window.removeEventListener('keydown', onKeydown)
})

watch(currentPath, () => {
  if (disposed) return
  resetFeedback()
  nextTick(() => {
    if (disposed) return
    scheduleFrame(() => {
      if (disposed) return
      resetScroller()
      renderLayuiNav()
      applyDocsEnhancements()
      collectHeadings()
      updateActiveHeading()
    })
  })
})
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

    <DocsHeader
      :side-collapsed="sideCollapsed"
      :mobile-sidebar-open="mobileSidebarOpen"
      :dark="dark"
      :current-path="currentPath"
      :with-base="withBase"
      @toggle-sidebar="toggleSidebar"
      @refresh="refreshPage"
      @open-search="handleOpenSearch"
      @toggle-theme="toggleTheme"
      @open-settings="handleOpenSettings"
    />

    <DocsSidebar
      :groups="sidebarGroups"
      :expanded-groups="expandedGroups"
      :current-path="currentPath"
      :site-logo="siteLogo"
      :with-base="withBase"
      :is-external="isExternal"
      @group-click="handleSidebarClick"
    />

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

              <DocsFeedbackCard
                v-if="!isHome"
                :feedback="feedback"
                @select="sendFeedback"
              />

              <DocsPagerCard
                v-if="!isHome"
                :prev-item="prevItem"
                :next-item="nextItem"
                :with-base="withBase"
                :is-external="isExternal"
              />
            </div>

            <DocsTocCard
              v-if="!isHome"
              :headings="tocHeadings"
              :active-heading="activeHeading"
              @navigate="handleTocNavigate"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
