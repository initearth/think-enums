import { colorSchemes } from '../color-schemes.js'
import { escapeHtml } from '../search-utils.js'

export function useSettings({ signal, overlay, theme, toast }) {
  function bindSettings(root) {
    const markActive = () => {
      root.querySelectorAll('[data-mode]').forEach((button) => {
        button.classList.toggle('layui-this', button.dataset.mode === (theme.dark.value ? 'dark' : 'light'))
      })
      root.querySelectorAll('[data-color]').forEach((button) => {
        button.classList.toggle('layui-this', button.dataset.color === theme.activeColor.value)
      })
    }

    root.querySelectorAll('[data-mode]').forEach((button) => {
      button.addEventListener(
        'click',
        () => {
          const next = button.dataset.mode === 'dark'
          if (next !== theme.dark.value) theme.toggleTheme()
          markActive()
        },
        { signal },
      )
    })

    root.querySelectorAll('[data-color]').forEach((button) => {
      button.addEventListener(
        'click',
        () => {
          theme.applyColor(button.dataset.color)
          markActive()
          toast('已切换配色')
        },
        { signal },
      )
    })

    markActive()
  }

  function openSettings(layuiApi) {
    if (overlay.hasActiveLayer()) overlay.closeActiveLayer()

    const swatches = colorSchemes
      .map(
        (scheme) => `
        <button type="button" data-color="${escapeHtml(scheme.id)}" title="${escapeHtml(scheme.label)}">
          <span class="docs-color-chip${theme.isLightColor(scheme.accent) ? ' docs-color-chip-light' : ''}" style="background:${scheme.accent}">${escapeHtml(scheme.label)}</span>
        </button>
      `,
      )
      .join('')

    const html = `
    <div class="docs-settings-layer" role="dialog" aria-modal="true" aria-label="主题设置">
      <div class="docs-settings-section">
        <strong>显示模式</strong>
        <div class="docs-mode-switch">
          <button type="button" data-mode="light">
            <span class="docs-mode-chip docs-mode-light">浅色</span>
          </button>
          <button type="button" data-mode="dark">
            <span class="docs-mode-chip docs-mode-dark">深色</span>
          </button>
        </div>
      </div>
      <div class="docs-settings-section">
        <strong>主题配色</strong>
        <div class="docs-color-grid">${swatches}</div>
      </div>
    </div>
  `

    if (layuiApi?.layer) {
      let controller = null
      layuiApi.layer.open({
        type: 1,
        title: false,
        closeBtn: 0,
        skin: 'docs-settings-skin',
        area: ['280px', '100%'],
        offset: 'rt',
        anim: 'slideLeft',
        shadeClose: true,
        scrollbar: false,
        content: html,
        success(layero, index) {
          if (isDisposed()) return
          controller = overlay.createLayerController('settings', () => layuiApi?.layer?.close(index), layero)
          overlay.bindLayerContent(layero, '.docs-settings-layer', bindSettings, controller.close)
        },
        end() {
          controller?.end()
          overlay.clearActiveLayerIfType('settings', controller)
        },
      })
      return
    }

    overlay.openFallbackModal(html, 'settings', bindSettings)
  }

  function isDisposed() {
    return signal.aborted
  }

  return { bindSettings, openSettings }
}
