# 文档站

本目录是 `think-enums` 的 VitePress 文档源，发布到 GitHub Pages 站点根目录：`https://initearth.github.io/think-enums/`。

## 本地开发

在仓库根目录运行：

```bash
npm install
npm run docs:dev      # http://localhost:5173/think-enums/
npm run docs:build    # 产物在 docs/.vitepress/dist
npm run docs:preview
```

`base` 默认为 `/think-enums/`。如需在本地用根路径预览，可覆盖：

```bash
VITEPRESS_BASE=/ npm run docs:dev
```

## 发布流程

`.github/workflows/docs.yml` 在以下情况触发：

- 推送 `v*` tag：构建后把产物提交到 `gh-pages` 分支根目录
- 手动运行：Actions → docs → Run workflow

发布使用 `peaceiris/actions-gh-pages`，配置 `publish_branch: gh-pages`、`publish_dir: docs/.vitepress/dist`、`keep_files: true`。首次运行时会自动创建 `gh-pages` 分支。

GitHub Pages 设置为 **Deploy from a branch**，分支 `gh-pages`、目录 `/ (root)`。

## 配置说明

`docs/.vitepress/config.js` 顶部常量维护仓库、包名与标题。修改 `REPO` 后，`base` 会随之变化，静态资源路径也会同步调整。

配置直接导出普通对象，没有引入 `defineConfig` 辅助函数；这避免了当前 Windows 环境下 VitePress 1.6.x 构建阶段的模块解析问题，不影响站点功能。

## 主题样式

文档站使用 [layui](https://github.com/layui/layui) `2.13.9` 作为 CSS 框架。样式入口在 `docs/.vitepress/theme/index.js`，layui CSS 通过低优先级 `@layer layui` 引入，避免覆盖 VitePress 默认布局；品牌色、卡片、按钮、表格和提示块在 `custom.css` 中统一覆盖。

调整颜色时优先修改 `custom.css` 顶部的 `--vp-c-brand-*` 等变量，不要直接修改 `node_modules` 中的 layui 文件。

## 内容结构

```text
docs/
├── .vitepress/
│   ├── config.js
│   └── theme/            layui 主题与覆盖样式
├── index.md              文档首页
├── changelog.md          版本说明（不维护根目录 CHANGELOG.md）
├── guide/                使用指南
├── api/                  API 参考
└── public/               logo / favicon
```

新增页面后，记得同步更新 `config.js` 的 `nav` 或 `sidebar`。
