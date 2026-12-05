import { ref } from 'vue'

export function useToc({ signal }) {
  const activeHeading = ref('')
  const tocHeadings = ref([])
  let docsScroller = null

  function collectHeadings() {
    tocHeadings.value = Array.from(document.querySelectorAll('.docs-content-card .vp-doc h2, .docs-content-card .vp-doc h3')).map((element) => ({
      slug: element.id,
      title: element.textContent.replace(/#/g, '').trim(),
      level: Number(element.tagName.slice(1)),
    }))
  }

  function refreshDocsScroller() {
    const scroller = document.querySelector('.docs-layout .layui-tab-item')
    if (docsScroller && docsScroller !== scroller) {
      docsScroller.removeEventListener('scroll', updateActiveHeading)
    }
    if (scroller && scroller !== docsScroller) {
      scroller.addEventListener('scroll', updateActiveHeading, { passive: true, signal })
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

    if (docsScroller && docsScroller.scrollTop + docsScroller.clientHeight >= docsScroller.scrollHeight - 4) {
      activeHeading.value = nodes[nodes.length - 1].id
      return
    }

    const boundary = docsScroller ? docsScroller.getBoundingClientRect().top + 100 : 140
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

  function resetScroller() {
    refreshDocsScroller()
    if (docsScroller) docsScroller.scrollTop = 0
  }

  function disposeToc() {
    docsScroller?.removeEventListener('scroll', updateActiveHeading)
    docsScroller = null
  }

  return {
    activeHeading,
    tocHeadings,
    collectHeadings,
    refreshDocsScroller,
    updateActiveHeading,
    onTocClick,
    resetScroller,
    disposeToc,
  }
}
