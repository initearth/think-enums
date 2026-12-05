# 文档站

本目录是 `think-enums` 的 VitePress 文档源，发布到 GitHub Pages 站点根目录：`https://initearth.github.io/think-enums/`。

## 本地开发

在仓库根目录运行：

```bash
npm install
npm run docs:dev      # http://localhost:5173/think-enums/
npm run docs:build    # 产物在 docs/.vitepress/dist
npm run docs:preview
npm run lint          # ESLint + eslint-plugin-vue
npm run test:docs     # 索引与主题 JS 单测
npm run check           # diff / lint / 单测 / 构建 / 锚点 / 体积预算
npm run test:assets     # 单独检查构建产物体积
composer check          # PHP 全量检查
composer docs:php:check # 单独校验 Markdown 中的 PHP 代码块
composer changelog:sync  # 同步根目录 CHANGELOG 到文档站
composer changelog:check # 校验文档站版本说明是否最新
```

`base` 默认为 `/think-enums/`。如需在本地用根路径预览，可覆盖：

```bash
VITEPRESS_BASE=/ npm run docs:dev
```

本文件通过 `config.js` 的 `srcExclude` 配置保留在仓库中，但不会发布为站点页面。

## 发布流程

`.github/workflows/docs.yml` 在以下情况触发：

- 推送 `v*` tag：构建后把产物提交到 `gh-pages` 分支根目录
- 手动运行：Actions → docs → Run workflow

发布使用 `peaceiris/actions-gh-pages`，配置 `publish_branch: gh-pages`、`publish_dir: docs/.vitepress/dist`、`keep_files: false`。首次运行时会自动创建 `gh-pages` 分支。

GitHub Pages 设置为 **Deploy from a branch**，分支 `gh-pages`、目录 `/ (root)`。

## 配置说明

`docs/.vitepress/config.js` 顶部常量维护仓库、包名与标题。修改 `REPO` 后，`base` 会随之变化，静态资源路径也会同步调整。

配置直接导出普通对象，没有引入 `defineConfig` 辅助函数；这避免了当前 Windows 环境下 VitePress 1.6.x 构建阶段的模块解析问题，不影响站点功能。

搜索索引由 `docs/.vitepress/search-index.js` 在构建期生成，前端首次打开搜索时按需加载。

## 主题样式

全站按 [MyTSA admin panel](https://initearth.github.io/mytsa-admin-iframe/panel.html) 的后台风格重写，采用 [layui](https://github.com/layui/layui) `2.13.9` 的 `layui-layout-admin` 结构：顶栏 + 深色侧栏 + 页签栏 + 卡片内容区。侧栏宽 230px，折叠后进入 60px 迷你模式；首页和 Markdown 文档页共用同一套框架。

- `Layout.vue` 自行组织顶栏、页签栏、左侧菜单和内容卡片，不再依赖 VitePress 默认三栏布局或右侧大纲。
- 顶栏左侧提供菜单折叠、文档首页和刷新入口；右侧提供搜索（`Ctrl+K` / `/`）、亮/暗模式、主题设置、GitHub 外链、更多面板和移动端目录抽屉。设置面板提供 8 组与 MyTSA 一致的配色，选择结果写入 `localStorage`，刷新后保留。
- 文档正文保留细线表格、圆角代码块与一键复制、Note / Tip / Warning / Danger 提示块、独立的阅读反馈卡片与卡片式上一篇/下一篇导航；本页大纲改为正文卡片内的横向链接。
- `Home.vue` 是后台工作台风格的首页内容：项目概览、快速安装、核心能力和文档导航，数据来自 `docs/index.md` 的 frontmatter。首页不再使用独立的 Hero 页面。
- `custom.css` 的变量与参考项目的 `theme/admin/css/variables.css` 对齐，负责面板尺寸、迷你侧栏、页签/卡片样式、工作台首页和 VitePress 正文桥接。

默认配色可在 `custom.css` 顶部的 `--docs-accent`、`--docs-side-bg`、`--docs-header-bg` 等变量中调整；新增可选配色时同步修改 `Layout.vue` 的 `colorSchemes`，不要直接修改 `node_modules` 中的 layui 文件。

## 内容结构

```text
think-enums/
├── .github/
│   ├── dependabot.yml         依赖更新配置
│   ├── release-drafter.yml    Release 草稿分类配置
│   └── workflows/
│       ├── ci.yml             质量检查与最低依赖
│       ├── docs.yml           gh-pages 发布
│       ├── release.yml        手动发布与 tag
│       └── release-drafter.yml Release 草稿/发布自动化
├── .vscode/settings.json      编辑器文件监听排除
├── docs/
│   ├── .vitepress/
│   │   ├── config.js
│   │   ├── search-index.js    构建期搜索索引
│   │   ├── theme/
│   │   │   ├── Home.vue       工作台首页内容
│   │   │   ├── Layout.vue     统一后台框架与主题设置
│   │   │   ├── index.js       主题入口与 layui CSS 引入
│   │   │   ├── color-schemes.js
│   │   │   ├── search-utils.js
│   │   │   └── custom.css     布局尺寸、正文桥接与首页样式
│   │   ├── cache/             构建缓存（不纳入版本管理/监听）
│   │   └── dist/              构建产物（不纳入版本管理/监听）
│   ├── index.md               首页数据与 frontmatter
│   ├── changelog.md           版本说明（由根目录 CHANGELOG.md 生成，禁止直接编辑）
│   ├── guide/                 使用指南
│   ├── api/                   API 参考
│   └── public/                logo / favicon
├── src/                       库源码
├── tests/
│   ├── *.php                  PHPUnit 与检查器单测
│   ├── *.test.mjs             搜索/主题 JS 单测
│   └── asset-budget.check.mjs 构建产物体积预算
├── tools/
│   ├── check-api-docs.php     API 签名/默认值/枚举成员检查
│   ├── check-doc-php.php      Markdown PHP 代码块语法检查
│   ├── release-changelog.php  Unreleased 转版本段
│   └── sync-changelog.php     CHANGELOG 同步到文档站
├── CHANGELOG.md               版本变更单一来源
├── composer.json
├── package.json
├── phpstan.neon
├── pint.json
└── README.md
```

新增页面后，记得同步更新 `config.js` 的 `sidebar`。
