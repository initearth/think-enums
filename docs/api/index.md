---
description: think-enums 公开类型与 API 文档导航。
---

# API 参考

本区是手写的核心 API 说明。`internal/` 下的类型属于内部实现，不承诺跨版本兼容。

## 公开类型

| 类型 | FQCN | 说明 |
| --- | --- | --- |
| [EnumEnhance](./enum-enhance.md) | `Initearth\ThinkEnums\support\EnumEnhance` | 枚举语义 trait |
| [EnhancedEnum](./types.md) | `Initearth\ThinkEnums\contract\EnhancedEnum` | 可选类型契约 |
| [EnumLabeler](./types.md) | `Initearth\ThinkEnums\contract\EnumLabeler` | 权威枚举文案契约 |
| [EnumI18n](./enum-i18n.md) | `Initearth\ThinkEnums\i18n\EnumI18n` | 多语言描述服务 |
| [EnumLabel](./enum-i18n.md) | `Initearth\ThinkEnums\facade\EnumLabel` | 静态门面 |
| `EnumService` | `Initearth\ThinkEnums\service\EnumService` | ThinkPHP 服务 |
| [HttpStatusCode](./types.md) | `Initearth\ThinkEnums\enums\HttpStatusCode` | HTTP 状态码枚举 |
| [ResolveMode](./types.md) | `Initearth\ThinkEnums\enums\ResolveMode` | 解析模式枚举 |
| [DuplicatePolicy](./types.md) | `Initearth\ThinkEnums\enums\DuplicatePolicy` | 重复值策略枚举 |
| [DuplicateValueException](./types.md) | `Initearth\ThinkEnums\exception\DuplicateValueException` | 重复值异常 |
| [ThinkEnumsException](./types.md) | `Initearth\ThinkEnums\exception\ThinkEnumsException` | 包异常标记接口 |
| [MissingLabelException](./types.md) | `Initearth\ThinkEnums\exception\MissingLabelException` | 严格模式缺文案异常 |
| [InvalidTranslationEntryException](./types.md) | `Initearth\ThinkEnums\exception\InvalidTranslationEntryException` | 非法翻译条目异常 |

## 静态门面

`EnumLabel` 代理 `EnumI18n` 的公开方法，服务发现完成后可用：

```php
use Initearth\ThinkEnums\facade\EnumLabel;

EnumLabel::label(UserType::ADMINISTRATOR);
```

## ThinkPHP 服务

`EnumService` 通过 Composer 的 `extra.think.services` 注册，公开生命周期方法：

- `register(): void`
- `boot(): void`
- `setDebugListener(?\Closure $listener): void`

它只绑定 `EnumI18n`，并在 `HttpEnd` 事件时清理实例缓存。可选的调试回调签名为 `function (string $event, array $context): void`：`resolve` 事件携带解析出的 `langPath`，`clear` 事件携带 `cleared` 与累计 `count`；传入 `null` 可取消监听。

## 可选：生成 PHPDoc 文档

可按需用 phpDocumentor 生成反射文档到 `docs/public/api/generated`：

```bash
composer require --dev phpdocumentor/phpdocumentor
vendor/bin/phpdoc -d src -t docs/public/api/generated --template=default
```

生成目录仅本地按需生成，不参与线上构建。
