---
description: 了解 think-enums 解决的问题、核心能力与文档导航。
---

# 简介

`think-enums` 是一个 PHP 枚举增强包，在原生 `BackedEnum` 之上提供语义解析、比较、导出与可替换的多语言描述，并内置 ThinkPHP 8 适配。

## 解决什么问题

原生枚举只提供 `from()` / `tryFrom()` 与 `cases()`。实际业务里通常还需要：

- 按 case name 或 value 解析，并严格区分整数与字符串
- 导出给前端的 `options` / `select` 数据
- 同一枚举在不同语言下输出不同文案
- 在队列、CLI 等常驻进程里限制缓存增长
- 在启动时发现重复 backing value，避免歧义解析

本包把这些能力收敛到一个 trait 和一个可替换的描述服务中。

## 设计原则

1. **不接管应用** —— 枚举不继承基类，只需 `use EnumEnhance`。
2. **失败要吵** —— 歧义值、非法值优先抛异常，`try*` 系列才返回 `null`。
3. **描述可替换** —— 描述经由 `EnumI18n`，可继承并覆盖 `load()` 接入其它翻译源。
4. **常驻进程友好** —— 描述与语言快照均有 LRU 上限，并可手动 `clear()`。

## 下一步

- [环境要求](./requirements.md) — 确认 PHP 与框架版本
- [安装](./installation.md) — Composer 安装与服务发现
- [快速开始](./quickstart.md) — 五分钟跑通描述输出
