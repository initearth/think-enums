---
description: PHP 8.4、ThinkPHP 8.1 与扩展依赖的环境要求。
---

# 环境要求

安装前请确认运行环境满足下表，否则 Composer 会在依赖解析阶段拒绝安装。

## 版本矩阵

| 项目 | 最低版本 | 推荐版本 | 说明 |
| --- | --- | --- | --- |
| PHP | 8.4 | 8.4 | 使用了 PHP 8.4 的非对称属性可见性等语法 |
| `topthink/framework` | 8.1 | 8.1 | 用于 `Lang`、容器与服务发现 |
| PHP 扩展 | `mbstring` | `json`、`ctype` | 本包直接使用 `mbstring`；ThinkPHP 框架依赖 `json`、`ctype` |
| Node（仅文档/开发） | 20.19 | 24 | lint 与文档构建依赖 ESLint 10 / happy-dom 21 |
| `phpunit/phpunit` | 11.5 | 11.5 | 仅开发依赖 |

## 框架兼容

- **仅支持 ThinkPHP 8.1+**：`composer.json` 强制依赖 `topthink/framework ^8.1`
- 服务发现会自动注册 `EnumService` 并绑定 `EnumI18n`
- 非 ThinkPHP 项目会被 Composer 拒绝安装；即使只使用语义解析 API 也不例外

## 检查环境

```bash
php -v
composer show topthink/framework
```

::: warning PHP 8.3 及以下
`composer.json` 将 PHP 约束为 `^8.4`。PHP 8.3 及以下无法通过 `composer require` 安装，不存在降级绕过的配置。
:::

## 下一步

- [安装](./installation.md)
- [快速开始](./quickstart.md)
