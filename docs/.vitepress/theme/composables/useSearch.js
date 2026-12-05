import { ref } from 'vue'
import { escapeHtml, highlightHtml, rankSearchItems, searchStatusMessage } from '../search-utils.js'

export function wrapSearchIndex(index, length) {
  if (!length) return -1
  return ((index % length) + length) % length
}

export function buildSummary(content = '', keyword = '') {
  const normalized = keyword.trim().toLowerCase()
  const index = normalized ? content.toLowerCase().indexOf(normalized) : -1
  const start = index >= 0 ? Math.max(0, index - 32) : 0
  const length = 110
  const fragment = content.slice(start, start + length).replace(/\s+/g, ' ').trim()
  if (!fragment) return ''
  return `${start > 0 ? '…' : ''}${fragment}${start + length < content.length ? '…' : ''}`
}

export function useSearch({ withBase, externalAttrs, signal, scheduleFrame, isDisposed, overlay }) {
  const searchItems = ref([])
  const searchStatus = ref('idle')
  let searchIndexPromise = null

  function loadSearchItems() {
    if (searchIndexPromise) return searchIndexPromise

    searchStatus.value = 'loading'
    searchIndexPromise = window
      .fetch(withBase('search-index.json'), { signal })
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
        if (error?.name === 'AbortError' || isDisposed()) return
        searchItems.value = []
        searchStatus.value = 'error'
      })

    return searchIndexPromise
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

    const next = wrapSearchIndex(index, links.length)
    links.forEach((link, current) => {
      const active = current === next
      link.classList.toggle('is-active', active)
      link.setAttribute('aria-selected', String(active))
    })
    input.setAttribute('aria-activedescendant', links[next].id)
    links[next].scrollIntoView({ block: 'nearest' })
    return next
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
        if (isDisposed() || !document.contains(list)) return
        refresh()
      }, 120)
    }

    refresh()
    loadSearchItems().then(() => {
      if (isDisposed() || !document.contains(list)) return
      refresh()
    })

    input.addEventListener('input', scheduleRefresh, { signal })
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
      { signal },
    )
    list.addEventListener(
      'click',
      (event) => {
        const link = event.target.closest('a[data-link]')
        if (!link) return
        window.clearTimeout(debounceTimer)
        close()
      },
      { signal },
    )

    scheduleFrame(() => {
      if (document.contains(input)) input.focus()
    })
  }

  function openSearch(layuiApi) {
    if (overlay.hasActiveLayer()) overlay.closeActiveLayer()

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
          if (isDisposed()) return
          controller = overlay.createLayerController('search', () => layuiApi?.layer?.close(index), layero)
          overlay.bindLayerContent(layero, '#docs-search-input', bindSearch, controller.close)
        },
        end() {
          controller?.end()
          overlay.clearActiveLayerIfType('search', controller)
        },
      })
      return
    }

    overlay.openFallbackModal(html, 'search', bindSearch)
  }

  return {
    searchItems,
    searchStatus,
    loadSearchItems,
    renderSearchResults,
    setActiveSearchResult,
    bindSearch,
    openSearch,
  }
}
