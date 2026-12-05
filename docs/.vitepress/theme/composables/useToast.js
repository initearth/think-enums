export function useToast() {
  let timer = null

  function toast(message) {
    if (timer) {
      window.clearTimeout(timer)
      timer = null
    }
    document.querySelector('.docs-toast')?.remove()

    const element = document.createElement('div')
    element.className = 'docs-toast'
    element.setAttribute('role', 'status')
    element.setAttribute('aria-live', 'polite')
    element.textContent = message
    document.body.appendChild(element)
    timer = window.setTimeout(() => {
      element.remove()
      timer = null
    }, 1200)
  }

  function disposeToast() {
    if (timer) window.clearTimeout(timer)
    timer = null
    document.querySelector('.docs-toast')?.remove()
  }

  return { toast, disposeToast }
}
