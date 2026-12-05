---
description: 安装 think-enums、注册服务并验证最小可用示例。
---

# 安装

## Composer 安装

```bash
composer require initearth/think-enums
php think service:discover
```

服务发现会把 `Initearth\ThinkEnums\service\EnumService` 注册到 ThinkPHP 应用，无需发布配置文件。

## 确认安装成功

```bash
composer show initearth/think-enums
```

输出中的 `versions` 一行即实际安装版本，可与 GitHub Releases 中的标签对应。

## 最小接入

在枚举中引入 trait：

```php
use Initearth\ThinkEnums\support\EnumEnhance;

enum UserType: int
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
```

在控制器中注入描述服务：

```php
use Initearth\ThinkEnums\i18n\EnumI18n;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }
}
```

::: tip 不需要继承基类
`EnhancedEnum` 是可选契约，仅在需要类型约束或 `instanceof` 判断时实现。
:::

## 下一步

- [快速开始](./quickstart.md) — 补上语言包与路由
- [定义枚举](./enums.md) — 了解 `defaultMessages()`
