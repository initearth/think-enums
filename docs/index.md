---
layout: home

hero:
  name: think-enums
  text: PHP 枚举增强与多语言描述
  tagline: 原生 BackedEnum 负责取值，本包补充语义解析、比较、导出与可替换描述。
  actions:
    - theme: brand
      text: 快速开始
      link: /latest/guide/quickstart
    - theme: alt
      text: 在 GitHub 查看
      link: https://github.com/initearth/think-enums

features:
  - title: 语义 API
    details: 按 name、value 或自动策略解析，严格区分整数与字符串 backing value。
  - title: 安全导出
    details: 重复值检测、类型保留的值键，以及面向前端的 options / select 映射。
  - title: ThinkPHP 集成
    details: 服务发现自动注册 EnumI18n，语言包、内置文案与 case 名三级回退。
  - title: 常驻进程友好
    details: 描述缓存与语言快照按 LRU 限制，任务边界可手动清理。

---

## 文档版本

本项目文档按版本发布，请选择你实际安装的版本：

- **[latest](https://initearth.github.io/think-enums/latest/)** — 最新稳定版，新项目从这里开始

::: tip 找不到对应版本？
运行 `composer show initearth/think-enums` 查看实际安装版本。版本快照由 tag 推送自动发布，新增版本后会在本页补充链接。
:::

## 安装

```bash
composer require initearth/think-enums
php think service:discover
```
