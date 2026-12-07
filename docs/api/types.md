---
description: EnhancedEnum、ResolveMode、DuplicatePolicy、HttpStatusCode 与包内异常类型参考。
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

## EnumLabeler

`Initearth\ThinkEnums\contract\EnumLabeler` 是权威枚举文案契约，由 `EnumI18n` 实现。

```php
interface EnumLabeler
{
    public function tryLabel(BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): ?string;
}
```

`tryLabel()` 只返回语言包或枚举内置文案；未配置时返回 `null`，不返回 case 名回退值。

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

## DuplicatePolicy

`Initearth\ThinkEnums\enums\DuplicatePolicy` 统一导出方法遇到重复 backing value 时的行为：

| 成员 | 行为 |
| --- | --- |
| `SKIP` | 跳过所有歧义值对应的 case |
| `KEEP` | 保留全部 case，重复键由 PHP 数组规则决定最终结果 |
| `THROW` | 抛 `DuplicateValueException` |

各导出方法的默认值保持既有行为，可显式传参覆盖：

```php
use Initearth\ThinkEnums\enums\DuplicatePolicy;

UserType::map(DuplicatePolicy::THROW);
UserType::toSelectArray($i18n, 'enums', DuplicatePolicy::SKIP);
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
| `defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array` | 内置中文文案，按 case name 索引 |

该枚举内置常用状态码的中文文案，未在语言包中覆盖的 case 回退到内置文案；其余 case 回退为格式化后的 case 名。需要其它语言时在语言包（`<语言路径>/<语言集>/enums.php`）中按 case 名覆盖即可：

```php
use Initearth\ThinkEnums\enums\HttpStatusCode;

HttpStatusCode::NOT_FOUND->statusClass();               // 4
HttpStatusCode::NOT_FOUND->isClientError();             // true
HttpStatusCode::OK->isSuccess();                        // true
HttpStatusCode::FOUND->isRedirect();                    // true
HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError(); // true

HttpStatusCode::fromValue(404);                         // HttpStatusCode::NOT_FOUND

HttpStatusCode::defaultMessages()['NOT_FOUND'];         // 请求的资源不存在
```

内置文案同时通过 `MESSAGES` 常量公开，按 case name 索引，便于宿主项目核对与复用。

## DuplicateValueException

`Initearth\ThinkEnums\exception\DuplicateValueException` 继承 `\ValueError`，在重复 backing value 导致无法唯一解析时抛出：

| 方法 | 说明 |
| --- | --- |
| `forValue(string $enumClass, int\|string $value, string $details = ''): self` | 为按值查找命中歧义创建异常，可附加诊断信息 |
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

## ThinkEnumsException

`Initearth\ThinkEnums\exception\ThinkEnumsException` 是本包**自定义异常**的标记接口，`DuplicateValueException`、`MissingLabelException` 与 `InvalidTranslationEntryException` 均实现它，可用 `catch (ThinkEnumsException $e)` 统一捕获这三个异常。

注意：解析与校验失败时抛出的原生异常（`\ValueError`、`\InvalidArgumentException`、`\LogicException`）**不实现**该接口，需按原生类型捕获。例如 `fromName()` 失败抛 `\ValueError`，`assertPathSegment()` 拒绝非法分组抛 `\InvalidArgumentException`。

## MissingLabelException

`Initearth\ThinkEnums\exception\MissingLabelException` 继承 `\RuntimeException`，在 `EnumI18n` 的 `strict` 缺文案模式下抛出。

## InvalidTranslationEntryException

`Initearth\ThinkEnums\exception\InvalidTranslationEntryException` 继承 `\InvalidArgumentException`。默认只通过诊断回调报告非法翻译条目；调用 `EnumI18n::setInvalidEntryListener()` 时传入 `$throwOnInvalid = true` 才会抛出该异常。
