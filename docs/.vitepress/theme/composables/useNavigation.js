import { computed, ref } from 'vue'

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

const sideGroupIcons = ['layui-icon-home', 'layui-icon-component', 'layui-icon-util', 'layui-icon-app']
const sideIconMap = {
  开始使用: 'layui-icon-home',
  核心能力: 'layui-icon-component',
  API: 'layui-icon-util',
  帮助与资源: 'layui-icon-app',
  项目信息: 'layui-icon-read',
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

  function sideIcon(text, index = 0) {
    return sideIconMap[text] ?? sideGroupIcons[index % sideGroupIcons.length]
  }

  function isGroupExpanded(group) {
    return Boolean(group.items?.length) && expandedGroups.value[group.text] !== false
  }

  function isSubgroupExpanded(group, item) {
    return Boolean(item.items?.length) && expandedGroups.value[`${group.text}/${item.text}`] !== false
  }

  function isActive(link = '') {
    const path = currentPath.value
    return path === link || (link !== '/' && path.startsWith(`${link}/`))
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
