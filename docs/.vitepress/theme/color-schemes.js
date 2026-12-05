// 与 MyTSA 的 8 组配色保持一致；Layout 和首屏预初始化脚本共用这一份数据。
export const colorSchemes = [
  { id: 'default', label: '默认青', accent: '#16baaa', side: '#23292e', logo: '#23292e', shades: ['#e8f7f5', '#a3e4dc', '#16baaa', '#0f8f83', '#09645c'] },
  { id: 'red', label: '中国红', accent: '#f5222d', side: '#4a1c1e', logo: '#f5222d', shades: ['#fdecec', '#f8b4b4', '#f5222d', '#b71c1c', '#7a1010'] },
  { id: 'orange', label: '亮丽橙', accent: '#ffb800', side: '#45350c', logo: '#ffb800', shades: ['#fff8e6', '#ffdb80', '#ffb800', '#cc9300', '#996e00'] },
  { id: 'yellow', label: '明快黄', accent: '#fadb14', side: '#473f15', logo: '#fadb14', shades: ['#fffbe6', '#fff08a', '#fadb14', '#b89e00', '#7a6700'] },
  { id: 'green', label: '清新绿', accent: '#16baaa', side: '#10413c', logo: '#16baaa', shades: ['#e8f7f5', '#a3e4dc', '#16baaa', '#0f8f83', '#09645c'] },
  { id: 'blue', label: '天空蓝', accent: '#1e9fff', side: '#0e2d43', logo: '#1e9fff', shades: ['#ecf5ff', '#a3c9f7', '#1e9fff', '#1677cc', '#0f5496'] },
  { id: 'indigo', label: '深靛蓝', accent: '#3f51b5', side: '#1b2041', logo: '#3f51b5', shades: ['#e8eaf6', '#9fa8da', '#3f51b5', '#283593', '#151b54'] },
  { id: 'purple', label: '贵族紫', accent: '#a233c6', side: '#3b1547', logo: '#a233c6', shades: ['#f6ecfb', '#d3a0e6', '#a233c6', '#7d2799', '#5a1d70'] },
]

export function resolveColorScheme(id) {
  return colorSchemes.find((item) => item.id === id) ?? colorSchemes[0]
}

export const THEME_STORAGE_KEY = 'think-enums:theme'
export const COLOR_STORAGE_KEY = 'think-enums:color'
export const LEGACY_THEME_STORAGE_KEY = 'docs-theme'
export const LEGACY_COLOR_STORAGE_KEY = 'docs-color'

function buildThemeVars(scheme, isDark) {
  return {
    'color-scheme': isDark ? 'dark' : 'light',
    '--docs-accent': scheme.accent,
    '--docs-side-bg': scheme.side,
    '--docs-logo-bg': isDark ? scheme.side : scheme.logo,
    '--docs-header-bg': isDark ? '#232324' : scheme.id === 'default' ? '#fafafa' : scheme.shades[3],
    '--docs-tab-bg': isDark ? '#232324' : scheme.shades[0],
    '--docs-header-text': isDark ? 'rgba(255, 255, 255, 0.8)' : scheme.id === 'default' ? '#000000' : '#ffffff',
    '--docs-tab-text': isDark ? 'rgba(255, 255, 255, 0.8)' : '#000000',
    '--vp-c-brand-1': isDark ? scheme.accent : scheme.shades[3],
    '--vp-c-brand-2': scheme.shades[4],
    '--vp-c-brand-3': scheme.accent,
    '--vp-c-brand-soft': `${scheme.accent}1f`,
  }
}

const themeVarTable = Object.fromEntries(
  colorSchemes.flatMap((scheme) => [
    [`${scheme.id}:light`, buildThemeVars(scheme, false)],
    [`${scheme.id}:dark`, buildThemeVars(scheme, true)],
  ]),
)

export function getThemeVars(scheme, isDark) {
  return { ...(themeVarTable[`${scheme.id}:${isDark ? 'dark' : 'light'}`] ?? themeVarTable['default:light']) }
}

export const themeMetaColors = {
  light: '#ffffff',
  dark: '#17171a',
}

export function resolveThemeMode(stored, prefersDark) {
  if (stored === 'dark' || stored === 'light') return stored
  return prefersDark ? 'dark' : 'light'
}

// 注入到 <head>，在首次绘制前同步应用主题/配色，避免 FOUC。
export function themeInitScript() {
  const schemes = JSON.stringify(colorSchemes)
  const table = JSON.stringify(themeVarTable)
  const metaColors = JSON.stringify(themeMetaColors)
  return `(function(){var s=${schemes};var t=${table};var metaColors=${metaColors};var storedTheme=null;var c='default';try{storedTheme=localStorage.getItem('${THEME_STORAGE_KEY}');if(storedTheme===null){storedTheme=localStorage.getItem('${LEGACY_THEME_STORAGE_KEY}');if(storedTheme!==null)localStorage.setItem('${THEME_STORAGE_KEY}',storedTheme)}var storedColor=localStorage.getItem('${COLOR_STORAGE_KEY}');if(storedColor===null){storedColor=localStorage.getItem('${LEGACY_COLOR_STORAGE_KEY}');if(storedColor!==null)localStorage.setItem('${COLOR_STORAGE_KEY}',storedColor)}if(storedColor)c=storedColor}catch(e){}try{var d=(storedTheme==='dark'||storedTheme==='light')?storedTheme:(!!(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light');var scheme=s.find(function(x){return x.id===c})||s[0];var v=t[scheme.id+':'+(d==='dark'?'dark':'light')]||t['default:light'];document.documentElement.classList.toggle('dark',d==='dark');var meta=document.querySelector('meta[name="theme-color"]');if(meta)meta.setAttribute('content',metaColors[d]);Object.keys(v).forEach(function(k){document.documentElement.style.setProperty(k,v[k])})}catch(e){}})()`
}
