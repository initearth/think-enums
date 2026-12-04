// ══════════════════════════════════════════════════════════
// 仓库 / 包信息
// ══════════════════════════════════════════════════════════
const OWNER = 'initearth'
const REPO = 'think-enums'
const PKG = 'initearth/think-enums'
const PKG_TITLE = 'think-enums'
const PKG_DESC = 'PHP 枚举增强工具，内置 ThinkPHP 8 多语言适配'
// 项目页默认 base 为 /<repo>/；自定义域名或本地根路径可设置 VITEPRESS_BASE=/。
// ══════════════════════════════════════════════════════════

const base = process.env.VITEPRESS_BASE || `/${REPO}/`
const assetBase = base
const repoUrl = `https://github.com/${OWNER}/${REPO}`
const pkgUrl = `https://packagist.org/packages/${PKG}`

export default {
  base,
  lang: 'zh-CN',
  title: PKG_TITLE,
  description: PKG_DESC,
  cleanUrls: true,
  lastUpdated: true,
  ignoreDeadLinks: true,
  appearance: false,

  head: [
    ['link', { rel: 'icon', type: 'image/svg+xml', href: `${assetBase}favicon.svg` }],
    ['meta', { name: 'theme-color', content: '#ffffff' }],
  ],

  themeConfig: {
    logo: '/logo.svg',

    nav: [
      { text: '指南', link: '/guide/', activeMatch: '/guide/' },
      { text: 'API', link: '/api/', activeMatch: '/api/' },
      { text: '示例', link: `${repoUrl}/tree/main/examples` },
      {
        text: '版本',
        items: [
          { text: '文档首页', link: '/' },
          { text: '版本说明', link: '/changelog' },
        ],
      },
    ],

    sidebar: [
      {
        text: '首页',
        collapsed: false,
        items: [
          { text: '文档首页', link: '/' },
          { text: '版本说明', link: '/changelog' },
          { text: '代码示例', link: `${repoUrl}/tree/main/examples` },
        ],
      },
      {
        text: '指南',
        collapsed: false,
        items: [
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
            text: '维护',
            collapsed: false,
            items: [{ text: '常见问题', link: '/guide/faq' }],
          },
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
        text: '关于',
        collapsed: false,
        items: [{ text: '关于我们', link: '/about' }],
      },
    ],

    search: {
      provider: 'local',
      options: {
        translations: {
          button: { buttonText: '搜索文档', buttonAriaLabel: '搜索文档' },
          modal: {
            noResultsText: '没有找到结果',
            resetButtonTitle: '清除条件',
            footer: { selectText: '选择', navigateText: '切换', closeText: '关闭' },
          },
        },
      },
    },

    socialLinks: [
      { icon: 'github', link: repoUrl },
    ],

    editLink: {
      pattern: `${repoUrl}/edit/main/docs/:path`,
      text: '在 GitHub 上编辑此页',
    },

    lastUpdatedText: '最后更新',
    docFooter: { prev: '上一页', next: '下一页' },
    outline: { level: [2, 3], label: '本页内容 (In this article)' },
    returnToTopLabel: '回到顶部',
    sidebarMenuLabel: '菜单',
    darkModeSwitchLabel: '主题',

    footer: {
      message: `基于 MIT 许可证发布 ｜ <a href="${pkgUrl}">Packagist</a>`,
      copyright: `Copyright © ${new Date().getFullYear()} initearth`,
    },
  },
}
