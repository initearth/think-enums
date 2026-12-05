---
description: EnhancedEnum、ResolveMode、HttpStatusCode 与 DuplicateValueException 类型参考。
---

# 类型与异常

## EnhancedEnum

`Initearth\ThinkEnums\contract\EnhancedEnum` 是可选契约，用于类型约束与 `instanceof` 判断。

```php
use Initearth\ThinkEnums\i18n\EnumI18n;

interface EnhancedEnum
{
    public const string DEFAULT_GROUP = 'enums';

    public function label(EnumI18n $i18n, string $group = self::DEFAULT_GROUP): string;

    public static function defaultGroup(): string;

    public static function defaultMessages(string $group = self::DEFAULT_GROUP): array;
}
```

契约定义了 `EnhancedEnum::DEFAULT_GROUP` 常量，以及 `label()`、`defaultGroup()` 与 `defaultMessages()` 方法签名。`defaultGroup()` 默认读取枚举自身的 `DEFAULT_GROUP` 常量，也可直接覆写来自定义默认语言分组。

## ResolveMode

`Initearth\ThinkEnums\enums\ResolveMode` 提供三种解析策略：

| 成员 | 行为 |
| --- | --- |
| `AUTO` | 先按 name，再按 value |
| `NAME` | 仅按 name，且要求输入为字符串 |
| `VALUE` | 仅按 backing value，严格区分类型 |

```php
use Initearth\ThinkEnums\enums\ResolveMode;

UserType::resolve(1, ResolveMode::VALUE);
```

## HttpStatusCode

`Initearth\ThinkEnums\enums\HttpStatusCode` 内置常用 HTTP 状态码，case 使用语义化名称：

| 方法 | 说明 |
| --- | --- |
| `statusClass(): int` | 状态码类别：1xx => 1、2xx => 2，依此类推 |
| `isSuccess(): bool` | 是否 2xx |
| `isRedirect(): bool` | 是否 3xx |
| `isClientError(): bool` | 是否 4xx |
| `isServerError(): bool` | 是否 5xx |

该枚举不内置文案，默认回退为格式化后的 case 名，本地化交由语言包：

```php
use Initearth\ThinkEnums\enums\HttpStatusCode;

HttpStatusCode::NOT_FOUND->statusClass();               // 4
HttpStatusCode::NOT_FOUND->isClientError();             // true
HttpStatusCode::OK->isSuccess();                        // true
HttpStatusCode::FOUND->isRedirect();                    // true
HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError(); // true

HttpStatusCode::fromValue(404);                         // HttpStatusCode::NOT_FOUND
```

## DuplicateValueException

`Initearth\ThinkEnums\exception\DuplicateValueException` 继承 `\ValueError`，在重复 backing value 导致无法唯一解析时抛出：

| 方法 | 说明 |
| --- | --- |
| `forValue(string $enumClass, int\|string $value): self` | 为按值查找命中歧义创建异常 |
| `forEnum(string $enumClass, array $duplicates, array $names = []): self` | 为枚举定义中的重复值创建异常 |

业务代码通常只需捕获，不必手工构造。异常也可通过 `\ValueError` 统一捕获：

```php
use Initearth\ThinkEnums\exception\DuplicateValueException;

try {
    UserType::assertUniqueValues();
} catch (DuplicateValueException $e) {
    // 处理重复值定义
}
```
