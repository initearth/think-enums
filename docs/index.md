---
layout: home
description: PHP 枚举增强与多语言描述工具，面向 ThinkPHP 8 的语义解析、比较、导出与缓存方案。

hero:
  name: think-enums
  badge: PHP 8.4+ · ThinkPHP 8.1+
  text: PHP 枚举增强与多语言描述
  tagline: 原生 BackedEnum 负责取值，本包补充语义解析、比较、导出与可替换描述。
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/quickstart
    - theme: alt
      text: 在 GitHub 查看
      link: https://github.com/initearth/think-enums

features:
  - title: 语义 API
    details: 按 name、value 或自动策略解析，严格区分整数与字符串 backing value。
    link: /api/enum-enhance
  - title: 安全导出
    details: 重复值检测、类型保留的值键，以及面向前端的 options / select 映射。
    link: /guide/enums
  - title: ThinkPHP 集成
    details: 服务发现自动注册 EnumI18n，语言包、内置文案与 case 名三级回退。
    link: /guide/i18n
  - title: 常驻进程友好
    details: 描述缓存与语言快照按 LRU 限制，任务边界可手动清理。
    link: /guide/lifecycle

install:
  title: 快速安装
  commands:
    - composer require initearth/think-enums
    - php think service:discover

status:
  - label: 稳定版本
    value: GitHub Releases
  - label: 运行环境
    value: PHP 8.4+
  - label: 框架支持
    value: ThinkPHP 8.1+
  - label: 开源协议
    value: MIT

---
