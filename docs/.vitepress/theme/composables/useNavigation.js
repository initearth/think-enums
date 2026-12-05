import { computed, ref } from 'vue'
import {
  isActive as isActiveLink,
  isGroupExpanded as isGroupExpandedWith,
  isSubgroupExpanded as isSubgroupExpandedWith,
  sideIcon,
} from '../utils/sidebar.js'

export function collectLinks(source, target = []) {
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

export function useNavigation({ site, page, scheduleFrame }) {
  const sideCollapsed = ref(false)
  const isSideToggling = ref(false)
  const isMobile = ref(false)
  const expandedGroups = ref({})

  let mobileQuery = null
  let sideToggleTimer = null
  let sidebarReturnFocus = null

  const currentPath = computed(() => {
    const relative = (page.value?.relativePath || 'index.md').replace(/\\/g, '/').replace(/\.md$/, '')
    if (relative === 'index' || relative === 'README') return '/'
    if (/\/index$/.test(relative)) return `/${relative.replace(/\/index$/, '')}/`
    return `/${relative}`
  })

  const sidebarGroups = computed(() => {
    const sidebar = site.value?.themeConfig?.sidebar ?? {}
    if (Array.isArray(sidebar)) return sidebar
    return Object.values(sidebar)[0] ?? []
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

  const mobileSidebarOpen = computed(() => isMobile.value && !sideCollapsed.value)

  function syncSidebarForViewport() {
    isMobile.value = mobileQuery?.matches ?? false
    if (isMobile.value) sideCollapsed.value = true
  }

  function attachMobileListener() {
    mobileQuery = window.matchMedia?.('(max-width: 768px)') ?? null
    syncSidebarForViewport()
    mobileQuery?.addEventListener?.('change', syncSidebarForViewport)
  }

  function detachMobileListener() {
    mobileQuery?.removeEventListener?.('change', syncSidebarForViewport)
    mobileQuery = null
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
        scheduleFrame(() => {
          if (target && typeof target.focus === 'function' && document.contains(target)) {
            target.focus()
          }
        })
      }
    }

    window.clearTimeout(sideToggleTimer)
    sideToggleTimer = window.setTimeout(() => {
      isSideToggling.value = false
    }, 280)
  }

  function isGroupExpanded(group) {
    return isGroupExpandedWith(group, expandedGroups.value)
  }

  function isSubgroupExpanded(group, item) {
    return isSubgroupExpandedWith(group, item, expandedGroups.value)
  }

  function isActive(link = '') {
    return isActiveLink(link, currentPath.value)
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

  function disposeNavigation() {
    window.clearTimeout(sideToggleTimer)
    detachMobileListener()
    sidebarReturnFocus = null
  }

  return {
    currentPath,
    sidebarGroups,
    currentLinks,
    prevItem,
    nextItem,
    sideCollapsed,
    isSideToggling,
    isMobile,
    mobileSidebarOpen,
    expandedGroups,
    attachMobileListener,
    detachMobileListener,
    syncSidebarForViewport,
    toggleSidebar,
    sideIcon,
    isGroupExpanded,
    isSubgroupExpanded,
    isActive,
    onSideGroupClick,
    refreshPage,
    disposeNavigation,
  }
}
