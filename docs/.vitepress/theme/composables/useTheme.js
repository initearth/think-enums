import { ref } from 'vue'
import {
  colorSchemes,
  resolveColorScheme,
  getThemeVars,
  resolveThemeMode,
  themeMetaColors,
  THEME_STORAGE_KEY,
  COLOR_STORAGE_KEY,
  LEGACY_THEME_STORAGE_KEY,
  LEGACY_COLOR_STORAGE_KEY,
} from '../color-schemes.js'

function safeGet(key, fallback = '') {
  try {
    return window.localStorage.getItem(key) ?? fallback
  } catch {
    return fallback
  }
}

function safeSet(key, value) {
  try {
    window.localStorage.setItem(key, value)
  } catch {
    // localStorage 不可用时静默降级，不影响主题切换。
  }
}

function safeRemove(key) {
  try {
    window.localStorage.removeItem(key)
  } catch {
    // localStorage 不可用时静默降级。
  }
}

function readPreference(key, legacyKey, fallback = '') {
  const current = safeGet(key, '')
  const legacy = safeGet(legacyKey, '')
  if (legacy) {
    safeRemove(legacyKey)
    if (!current) {
      safeSet(key, legacy)
      return legacy
    }
  }
  return current || fallback
}

export function isLightColor(hex = '') {
  const value = hex.replace('#', '')
  const r = parseInt(value.slice(0, 2), 16)
  const g = parseInt(value.slice(2, 4), 16)
  const b = parseInt(value.slice(4, 6), 16)
  return (r * 299 + g * 587 + b * 114) / 1000 > 160
}

export function useTheme() {
  const dark = ref(false)
  const activeColor = ref('default')
  let themeQuery = null

  function applyColor(id, persist = true) {
    const scheme = resolveColorScheme(id)
    activeColor.value = scheme.id
    Object.entries(getThemeVars(scheme, dark.value)).forEach(([name, value]) => {
      document.documentElement.style.setProperty(name, value)
    })
    if (persist) safeSet(COLOR_STORAGE_KEY, activeColor.value)
  }

  function applyTheme(value) {
    dark.value = value
    document.documentElement.classList.toggle('dark', dark.value)
    const meta = document.querySelector('meta[name="theme-color"]')
    if (meta) meta.setAttribute('content', themeMetaColors[dark.value ? 'dark' : 'light'])
    applyColor(activeColor.value, false)
  }

  function initTheme() {
    activeColor.value = resolveColorScheme(readPreference(COLOR_STORAGE_KEY, LEGACY_COLOR_STORAGE_KEY, 'default')).id
    const prefersDark = themeQuery?.matches ?? false
    applyTheme(resolveThemeMode(readPreference(THEME_STORAGE_KEY, LEGACY_THEME_STORAGE_KEY), prefersDark) === 'dark')
  }

  function syncSystemTheme(event) {
    if (readPreference(THEME_STORAGE_KEY, LEGACY_THEME_STORAGE_KEY)) return
    applyTheme(event.matches)
  }

  function toggleTheme() {
    applyTheme(!dark.value)
    safeSet(THEME_STORAGE_KEY, dark.value ? 'dark' : 'light')
  }

  function attachSystemListener() {
    themeQuery = window.matchMedia?.('(prefers-color-scheme: dark)') ?? null
    initTheme()
    themeQuery?.addEventListener?.('change', syncSystemTheme)
  }

  function detachSystemListener() {
    themeQuery?.removeEventListener?.('change', syncSystemTheme)
    themeQuery = null
  }

  return {
    dark,
    activeColor,
    colorSchemes,
    applyColor,
    applyTheme,
    toggleTheme,
    attachSystemListener,
    detachSystemListener,
    isLightColor,
  }
}
