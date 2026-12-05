import assert from 'node:assert/strict'
import test from 'node:test'
import {
  colorSchemes,
  getThemeVars,
  resolveColorScheme,
  resolveThemeMode,
  themeInitScript,
  themeMetaColors,
  THEME_STORAGE_KEY,
  COLOR_STORAGE_KEY,
  LEGACY_THEME_STORAGE_KEY,
  LEGACY_COLOR_STORAGE_KEY,
} from '../docs/.vitepress/theme/color-schemes.js'

test('resolveThemeMode only accepts explicit stored values', () => {
  assert.equal(resolveThemeMode('dark', false), 'dark')
  assert.equal(resolveThemeMode('light', true), 'light')
  assert.equal(resolveThemeMode('', true), 'dark')
  assert.equal(resolveThemeMode('unknown', false), 'light')
  assert.equal(resolveThemeMode(null, true), 'dark')
})

test('getThemeVars applies color-scheme and dark overrides', () => {
  const scheme = resolveColorScheme('default')
  const light = getThemeVars(scheme, false)
  const dark = getThemeVars(scheme, true)

  assert.equal(light['color-scheme'], 'light')
  assert.equal(dark['color-scheme'], 'dark')
  assert.equal(light['--docs-logo-bg'], scheme.logo)
  assert.equal(dark['--docs-logo-bg'], scheme.side)
  assert.equal(dark['--vp-c-brand-1'], scheme.accent)
})

test('themeInitScript uses serializable vars and migrates legacy preferences', () => {
  const script = themeInitScript()

  assert.ok(!script.includes('getThemeVars.toString'))
  assert.ok(!script.includes('var getThemeVars='))
  assert.ok(script.includes('var t='))
  assert.ok(script.includes('"default:dark"'))
  assert.ok(script.includes(THEME_STORAGE_KEY))
  assert.ok(script.includes(COLOR_STORAGE_KEY))
  assert.ok(script.includes(LEGACY_THEME_STORAGE_KEY))
  assert.ok(script.includes(LEGACY_COLOR_STORAGE_KEY))
  assert.ok(script.includes('"color-scheme"'))
  assert.ok(script.includes('theme-color'))
  assert.ok(script.includes(themeMetaColors.dark))
  assert.equal(colorSchemes.length, 8)
})
