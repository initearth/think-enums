const controllers = new Set()

export function closeActiveLayer() {
  for (const controller of [...controllers]) {
    controller.close()
  }
}

const FOCUSABLE_SELECTOR = [
  'a[href]',
  'button:not([disabled])',
  'input:not([disabled]):not([type="hidden"])',
  'select:not([disabled])',
  'textarea:not([disabled])',
  '[tabindex]:not([tabindex="-1"])',
].join(',')

export function useOverlayLayer({ signal, scheduleFrame }) {
  let activeLayer = null

  function hasActiveLayer() {
    return Boolean(activeLayer)
  }

  function clearActiveLayerIfType(type, controller = null) {
    if (activeLayer?.type === type && !controller) activeLayer = null
  }

  function focusableElements(root) {
    if (!root) return []

    return [...root.querySelectorAll(FOCUSABLE_SELECTOR)]
      .filter((element) => element.getClientRects().length > 0)
  }

  function createLayerController(type, rawClose, root = null) {
    const previousFocus = document.activeElement
    const dialogRoot = root?.querySelector ? root : root?.[0] ?? null
    let closed = false
    const controller = {}

    const finish = (shouldClose) => {
      if (closed) return
      closed = true
      controllers.delete(controller)
      if (activeLayer?.controller === controller) activeLayer = null
      if (shouldClose) rawClose?.()
      if (previousFocus && typeof previousFocus.focus === 'function' && document.contains(previousFocus)) {
        previousFocus.focus()
      }
    }

    const close = () => finish(true)
    const end = () => finish(false)
    controller.type = type
    controller.close = close
    controller.end = end

    activeLayer = { type, close, end, controller }
    controllers.add(controller)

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
      }, { signal })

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
      { signal },
    )
    onReady(overlay, close)
  }

  return {
    hasActiveLayer,
    clearActiveLayerIfType,
    createLayerController,
    bindLayerContent,
    openFallbackModal,
    closeActiveLayer: () => activeLayer?.close(),
  }
}
