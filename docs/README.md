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

文档站以 [layui](https://github.com/layui/layui) `2.13.9` 内置 CSS 与组件为主，不再通过低优先级 `@layer` 重新实现组件样式：

- `docs/.vitepress/theme/index.js` 直接引入 `layui/dist/css/layui.css`，并启用自定义 `Layout.vue`。
- `Home.vue` 用 `layui-container`、`layui-nav`、`layui-row`、`layui-card`、`layui-btn`、`layui-panel`、`layui-elem-field` 等组件重写首页，内容来自 `docs/index.md` 的 frontmatter。
- `Layout.vue` 为普通文档页映射 layui 类：表格对应 `layui-table`，引用对应 `layui-elem-quote`，行内代码对应 `layui-code`，按钮对应 `layui-btn`。
- `custom.css` 只保留少量桥接样式，用于修复 VitePress 与 layui 的布局冲突及品牌色变量，不重复实现 layui 组件。

调整颜色时优先修改 `custom.css` 顶部的 `--vp-c-brand-*` 等变量，不要直接修改 `node_modules` 中的 layui 文件。

## 内容结构

```text
docs/
├── .vitepress/
│   ├── config.js
│   └── theme/
│       ├── Home.vue          layui 组件首页
│       ├── Layout.vue        首页切换与文档页组件映射
│       ├── index.js          主题入口与 layui CSS 引入
│       └── custom.css        少量桥接样式
├── index.md                  首页数据与 frontmatter
├── changelog.md              版本说明（不维护根目录 CHANGELOG.md）
├── guide/                    使用指南
├── api/                      API 参考
└── public/                   logo / favicon
```

新增页面后，记得同步更新 `config.js` 的 `nav` 或 `sidebar`。
