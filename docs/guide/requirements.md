# 环境要求

安装前请确认运行环境满足下表，否则 Composer 会在依赖解析阶段拒绝安装。

## 版本矩阵

| 项目 | 最低版本 | 推荐版本 | 说明 |
| --- | --- | --- | --- |
| PHP | 8.4 | 8.4 | 使用了 PHP 8.4 的非对称属性可见性等语法 |
| `topthink/framework` | 8.1 | 8.1 | 用于 `Lang`、容器与服务发现 |
| 扩展 | 无强制要求 | `json`、`mbstring` | CI 安装这两项扩展 |
| `phpunit/phpunit` | 11.5 | 11.5 | 仅开发依赖 |

## 框架兼容

- **ThinkPHP 8.1**：通过服务发现注册 `EnumService`，自动绑定 `EnumI18n`
- **其它 Composer 项目**：可使用语义解析、比较与导出 API；描述 API 仍依赖 `think\Lang`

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
