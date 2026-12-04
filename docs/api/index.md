# API 参考

本区是手写的核心 API 说明。`internal/` 下的类型属于内部实现，不承诺跨版本兼容。

## 公开类型

| 类型 | FQCN | 说明 |
| --- | --- | --- |
| [EnumEnhance](./enum-enhance) | `Initearth\ThinkEnums\support\EnumEnhance` | 枚举语义 trait |
| `EnhancedEnum` | `Initearth\ThinkEnums\contract\EnhancedEnum` | 可选类型契约 |
| [EnumI18n](./enum-i18n) | `Initearth\ThinkEnums\i18n\EnumI18n` | 多语言描述服务 |
| `EnumLabel` | `Initearth\ThinkEnums\facade\EnumLabel` | 静态门面 |
| `EnumService` | `Initearth\ThinkEnums\service\EnumService` | ThinkPHP 服务 |
| [类型与异常](./types) | — | `ResolveMode`、`HttpStatusCode`、异常类型 |

## 静态门面

`EnumLabel` 代理 `EnumI18n` 的公开方法，服务发现完成后可用：

```php
use Initearth\ThinkEnums\facade\EnumLabel;

EnumLabel::label(UserType::ADMINISTRATOR);
```

## 可选：生成 PHPDoc 文档

可按需用 phpDocumentor 生成反射文档到 `docs/public/api/generated`：

```bash
composer require --dev phpdocumentor/phpdocumentor
vendor/bin/phpdoc -d src -t docs/public/api/generated --template=default
```

生成目录应加入 `.gitignore`，由构建流程按需生成，避免与源码不同步。
