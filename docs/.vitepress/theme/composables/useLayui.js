export function useLayui(isDisposed = () => false) {
  let layuiApi = null
  let loadTimer = null

  async function loadLayui() {
    try {
      const module = await import('layui/dist/layui.js')
      if (isDisposed()) return
      layuiApi = window.layui || module?.default || null

      if (layuiApi?.use) {
        await Promise.race([
          new Promise((resolve) => layuiApi.use(['element', 'layer', 'util'], resolve)),
          new Promise((resolve) => {
            loadTimer = window.setTimeout(resolve, 800)
          }),
        ])
        if (isDisposed()) return
        window.clearTimeout(loadTimer)
        loadTimer = null
      }
    } catch {
      if (!isDisposed()) layuiApi = null
    }
  }

  function renderLayuiNav() {
    if (!layuiApi?.element) return
    document.querySelectorAll('.mytsa-nav-tree .layui-nav-more, .mytsa-nav-tree .layui-nav-bar').forEach((node) => node.remove())
  }

  function getApi() {
    return layuiApi
  }

  function disposeLayui() {
    if (loadTimer) window.clearTimeout(loadTimer)
    loadTimer = null
    layuiApi = null
  }

  return { loadLayui, renderLayuiNav, getApi, disposeLayui }
}
