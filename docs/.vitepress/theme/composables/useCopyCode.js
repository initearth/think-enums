export function useCopyCode({ signal, toast }) {
  const copyResetTimers = new WeakMap()
  const copyTimerIds = new Set()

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

  function clearCopyReset(button) {
    const previous = copyResetTimers.get(button)
    if (!previous) return
    window.clearTimeout(previous)
    copyTimerIds.delete(previous)
    copyResetTimers.delete(button)
  }

  function setCopyReset(button) {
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
          clearCopyReset(button)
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
        { signal },
      )

      block.appendChild(button)
    })
  }

  function enhanceTables() {
    document.querySelectorAll('.vp-doc table').forEach((table) => {
      table.classList.add('layui-table')
      if (!table.closest('.docs-table-scroll')) {
        const wrapper = document.createElement('div')
        wrapper.className = 'docs-table-scroll'
        table.parentNode.insertBefore(wrapper, table)
        wrapper.appendChild(table)
      }
    })
  }

  function applyDocsEnhancements() {
    enhanceTables()
    enhanceCodeBlocks()
  }

  function disposeCopyTimers() {
    copyTimerIds.forEach((id) => window.clearTimeout(id))
    copyTimerIds.clear()
  }

  return { applyDocsEnhancements, enhanceCodeBlocks, enhanceTables, disposeCopyTimers }
}
