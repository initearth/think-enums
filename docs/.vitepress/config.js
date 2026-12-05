import { themeInitScript } from './theme/color-schemes.js'
import { docsSearchIndexPlugin } from './search-index.js'

// ══════════════════════════════════════════════════════════
// 仓库 / 包信息
// ══════════════════════════════════════════════════════════
const OWNER = 'initearth'
const REPO = 'think-enums'
const PKG_TITLE = 'think-enums'
const PKG_DESC = 'PHP 枚举增强工具，内置 ThinkPHP 8 多语言适配'
// 项目页默认 base 为 /<repo>/；自定义域名或本地根路径可设置 VITEPRESS_BASE=/。
// ══════════════════════════════════════════════════════════

const rawBase = process.env.VITEPRESS_BASE || `/${REPO}/`
const base = rawBase.endsWith('/') ? rawBase : `${rawBase}/`
const assetBase = base
const rawSiteUrl = process.env.VITEPRESS_SITE_URL || 'https://initearth.github.io/think-enums/'
const siteUrl = rawSiteUrl.endsWith('/') ? rawSiteUrl : `${rawSiteUrl}/`
const repoUrl = `https://github.com/${OWNER}/${REPO}`

export default {
  base,
  lang: 'zh-CN',
  title: PKG_TITLE,
  description: PKG_DESC,
  cleanUrls: true,
  lastUpdated: false,
  ignoreDeadLinks: false,
  appearance: false,
  srcExclude: ['README.md'],

  vite: {
    plugins: [docsSearchIndexPlugin()],
    server: {
      watch: {
        ignored: ['**/docs/.vitepress/dist/**', '**/.vitepress/dist/**'],
      },
    },
  },

  head: [
    ['link', { rel: 'icon', type: 'image/svg+xml', href: `${assetBase}favicon.svg` }],
    ['meta', { name: 'theme-color', content: '#ffffff' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:image', content: `${siteUrl}logo.png` }],
    ['meta', { property: 'og:image:width', content: '663' }],
    ['meta', { property: 'og:image:height', content: '663' }],
    ['meta', { name: 'twitter:card', content: 'summary' }],
    ['script', {}, themeInitScript()],
  ],

  transformHead({ page, title, description }) {
    const normalized = String(page ?? '')
      .replace(/\\/g, '/')
      .replace(/\.md$/, '')
      .replace(/\/index$/, '/')
    const path = normalized === 'index' ? '' : normalized.replace(/^\//, '')
    const pageUrl = `${siteUrl}${path}`
    return [
      ['link', { rel: 'canonical', href: pageUrl }],
      ['meta', { property: 'og:url', content: pageUrl }],
      ['meta', { property: 'og:title', content: title }],
      ['meta', { property: 'og:description', content: description }],
    ]
  },

  themeConfig: {
    logo: '/logo.svg',

    sidebar: [
      {
        text: '开始使用',
        collapsed: false,
        items: [
          { text: '简介', link: '/guide/' },
          { text: '环境要求', link: '/guide/requirements' },
          { text: '安装', link: '/guide/installation' },
          { text: '快速开始', link: '/guide/quickstart' },
        ],
      },
      {
        text: '核心能力',
        collapsed: false,
        items: [
          { text: '定义枚举', link: '/guide/enums' },
          { text: '多语言', link: '/guide/i18n' },
          { text: '缓存与生命周期', link: '/guide/lifecycle' },
        ],
      },
      {
        text: 'API',
        collapsed: false,
        items: [
          { text: '总览', link: '/api/' },
          { text: 'EnumEnhance', link: '/api/enum-enhance' },
          { text: 'EnumI18n', link: '/api/enum-i18n' },
          { text: '类型与异常', link: '/api/types' },
        ],
      },
      {
        text: '帮助与资源',
        collapsed: false,
        items: [
          { text: '常见问题', link: '/guide/faq' },
          { text: '代码示例', link: `${repoUrl}/tree/main/examples` },
        ],
      },
      {
        text: '项目信息',
        collapsed: false,
        items: [
          { text: '版本说明', link: '/changelog' },
          { text: '关于我们', link: '/about' },
        ],
      },
    ],
  },
}
