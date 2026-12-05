---
description: 在 BackedEnum 中引入 EnumEnhance trait 与可选 EnhancedEnum 契约。
---

# 定义枚举

## 引入 trait

只需要 `use EnumEnhance`。需要类型约束时再实现 `EnhancedEnum`：

```php
use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;

    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return [
            'ADMINISTRATOR' => '管理员',
            'MODERATOR'     => '主持人',
        ];
    }
}
```

## 内置文案

`defaultMessages()` 可选，trait 默认返回空数组。描述解析优先级为：

1. 当前语言集的语言包
2. `defaultMessages()` 中按 case name 的文案
3. 格式化后的 case 名（`NOT_FOUND` → `Not Found`）

`$group` 传入时已归一化为小写，可按分组返回不同文案：

```php
public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
{
    return $group === 'admin'
        ? ['ADMINISTRATOR' => '系统管理员']
        : ['ADMINISTRATOR' => '管理员'];
}
```

## 默认分组

`defaultGroup()` 决定未显式传 `$group` 时使用的语言分组，默认读取枚举自身的 `DEFAULT_GROUP` 常量：

```php
enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    public const string DEFAULT_GROUP = 'admin';

    case ADMINISTRATOR = 0;
}
```

也可以直接覆写 `defaultGroup()`；trait 的 `label()`、`labels()`、`options()`、`toArray()` 和 `toSelectArray*()` 都会统一使用它。

## 启动自检

重复 backing value 无法按值唯一确定 case。启动时可主动检查：

```php
UserType::assertUniqueValues();
```

存在重复值时抛 `DuplicateValueException`，该异常继承自 `\ValueError`。

## 下一步

- [多语言](./i18n.md) — 配置语言包与自定义翻译源
- [EnumEnhance API](../api/enum-enhance.md) — 全部解析与导出方法
