---
description: EnumI18n 构造函数、描述解析顺序、缓存配置与门面用法。
---

# EnumI18n

`Initearth\ThinkEnums\i18n\EnumI18n` 负责按当前语言集解析 case 描述。

## 构造函数

```php
public function __construct(Lang $lang, string $langPath, int $maxEntries = 256, int $maxSnapshots = 32, string $missingLabelMode = 'fallback');
```

参数在构造函数中提升为 `private readonly` 属性：

- `$lang`：ThinkPHP 的 `think\Lang` 实例
- `$langPath`：语言文件根目录，服务默认绑定为 `<应用目录>/lang`（可通过 `lang.lang_path` 或顶层 `lang_path` 配置覆盖）
- `$maxEntries`：描述缓存上限，默认 `256`
- `$maxSnapshots`：语言快照上限，默认 `32`
- `$missingLabelMode`：`fallback`（默认）按 case 名格式化兜底；`strict` 在缺少语言包文案与内置文案时抛 `MissingLabelException`

## 方法

| 方法 | 说明 |
| --- | --- |
| `label(BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): string` | 按语言包、内置文案、case 名回退解析描述 |
| `clear(): void` | 清空描述缓存与语言文件快照 |
| `setInvalidEntryListener(?\Closure $listener, bool $throwOnInvalid = false): void` | 注册非法翻译条目诊断，可选开启严格抛错 |

## 描述解析顺序

1. 当前语言集与分组的语言文件
2. case 所属枚举的 `defaultMessages()`
3. 格式化后的 case 名，例如 `NOT_FOUND` → `Not Found`；使用 `mb_convert_case(..., MB_CASE_TITLE, 'UTF-8')`，支持非 ASCII case 名如 `CAFÉ` → `Café`

语言文件结构：

```php
return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
    ],
];
```

完整类名优先，短类名兜底；键名大小写不敏感。

## 扩展翻译源

继承后覆盖 `load()` 即可接入数据库、Redis 等翻译源：

```php
protected function load(string $langset, string $group): array
{
    // 返回 ['类名或短类名' => ['CASE_NAME' => '文案']]
    return [];
}
```

返回值与语言文件保持一致即可；`EnumI18n` 会在 `load()` 之后统一做大小写归一化和合法性过滤，键名无需预先转小写。

## 非法条目诊断

默认会静默忽略非法翻译条目。调用 `setInvalidEntryListener()` 可注册回调，接收 `langset`、`group`、`class`、`case` 与 `reason`；传入 `$throwOnInvalid = true` 时还会抛出 `InvalidTranslationEntryException`。

类名或 case 名归一化后发生冲突时，后出现的条目会被忽略，保留先出现的文案；冲突也会通过上述 listener 报告，严格模式下抛出异常。

```php
$i18n->setInvalidEntryListener(static function (array $entry): void {
    logger()->warning('Invalid enum translation entry', $entry);
}, true);
```

继承类需要绑定到 `EnumI18n::class` 键，才能被 `EnumService` 在 `HttpEnd` 自动清理。

## 静态门面

`Initearth\ThinkEnums\facade\EnumLabel` 代理 `EnumI18n` 的公开方法：

```php
use Initearth\ThinkEnums\facade\EnumLabel;

EnumLabel::label(UserType::ADMINISTRATOR);
```

门面依赖容器初始化，服务发现完成后可用。
