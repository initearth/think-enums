# think-enums

PHP 枚举增强工具，内置 ThinkPHP 8 多语言适配。原生 `BackedEnum` 负责取值，本包提供语义解析、比较、导出与可替换的多语言描述。

## 环境要求

- PHP 8.4+
- `topthink/framework` 8.1+

## 安装

```shell
composer require initearth/think-enums
php think service:discover
```

`EnumService` 由 ThinkPHP 服务发现自动注册，无需发布配置文件。

## 公开 API

- `EnumEnhance`：枚举语义 trait
- `EnhancedEnum`：可选契约，需要 `instanceof` 判断时实现
- `EnumI18n`：多语言核心服务
- `EnumLabel`：可选静态门面
- `EnumService`：ThinkPHP 服务
- `HttpStatusCode`：内置 HTTP 状态码枚举（语义化命名与状态分类）
- `ResolveMode`、`DuplicateValueException`：解析策略与歧义异常

`internal/` 下的类型属于内部实现，不承诺跨版本兼容。

## 定义枚举

枚举只需 `use EnumEnhance`；需要类型约束时再 `implements EnhancedEnum`：

```php
use Initearth\ThinkEnums\EnumEnhance;
use Initearth\ThinkEnums\EnhancedEnum;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;

    public static function defaultMessages(string $group = 'enums'): array
    {
        return [
            'ADMINISTRATOR' => '管理员',
            'MODERATOR' => '主持人',
        ];
    }
}
```

`defaultMessages()` 按 case name 索引，是翻译未命中时的兜底。

## 多语言配置

语言文件放在 `<项目根>/lang/<语言集>/<分组>.php`，默认分组为 `enums`：

```php
// lang/zh-cn/enums.php
return [
    'UserType' => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR' => '主持人',
    ],
];
```

```php
// lang/en/enums.php
return [
    'UserType' => [
        'ADMINISTRATOR' => 'Administrator',
        'MODERATOR' => 'Moderator',
    ],
];
```

键格式为 `<枚举类名> => [<case name> => 文案]`，大小写不敏感。优先按完整类名匹配，未命中时回退到短类名：

```php
// lang/zh-cn/enums.php
use App\Enums\UserType;

return [
    UserType::class => ['ADMINISTRATOR' => '管理员'], // 完整类名，推荐
    'LegacyType'    => ['ACTIVE' => '启用'],          // 短类名兜底
];
```

同名短类（如 `App\UserType` 与 `Admin\UserType`）建议用完整类名键区分。语言集由 ThinkPHP 的 `Lang::getLangSet()` 决定，`?lang=en`、请求头、Cookie 等语言侦测机制沿用 ThinkPHP 自身配置。

`EnumI18n` 会在首次读取时懒加载对应文件并缓存；切换语言集后自动使用新文件。描述缓存与语言文件快照均按 LRU 限制条目数量，避免常驻进程无限增长。语言集和分组名只允许字母、数字、`-`、`_`，其它字符会抛 `InvalidArgumentException`。

`clear()` 可重置实例缓存。`EnumService` 默认在 `HttpEnd` 时清理容器里的单例，且只在该实例确实被创建过时触发；队列、CLI 及其它常驻进程不会收到 `HttpEnd`，需要在任务边界手动调用 `$i18n->clear()`。自行 `new EnumI18n(...)` 的实例不受服务管理，同样需要自行清理。

默认语言路径是项目根目录下的 `lang/`；如需自定义，可重新绑定容器：

```php
$this->app->instance(EnumI18n::class, new EnumI18n(
    $this->app->make('lang'),
    $this->app->getRootPath() . 'resources' . DIRECTORY_SEPARATOR . 'lang'
));
```

子类可覆盖 `protected load()` 接入 DB/Redis 等其它翻译源，返回结构与语言文件一致；公开 `label()` 用法不变。若继承后仍希望 `HttpEnd` 自动清理，请把子类绑定到 `EnumI18n::class` 这个键，例如 `$this->app->instance(EnumI18n::class, $subclass)`；绑定到其它标识时服务不会感知，需在任务边界自行调用 `clear()`。

## 使用描述

```php
use Initearth\ThinkEnums\EnumI18n;
use Initearth\ThinkEnums\facade\EnumLabel;

// 门面
EnumLabel::label(UserType::ADMINISTRATOR);

// 注入
final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function index()
    {
        return json([
            'labels' => UserType::labels($this->i18n),
            'options' => UserType::options($this->i18n),
        ]);
    }
}
```

导出方法：

```php
UserType::labels($i18n);          // ['ADMINISTRATOR' => '管理员', ...]
UserType::options($i18n);         // [['label' => '管理员', 'value' => 0], ...]
UserType::toArray($i18n);         // 含 name/value/description 的明细
UserType::toSelectArray($i18n);   // [0 => '管理员', ...]
UserType::toSelectArrayByValueKey($i18n); // ['i:0' => '管理员', ...]，数字字符串值保留类型
```

`toSelectArray()` 与 `map()` 一样遵循 PHP 数组键规则；数字字符串值请使用 `toSelectArrayByValueKey()`，其键由 `valueKey()` 生成。

自定义分组时传入第二个参数，例如 `$i18n->label(UserType::ADMINISTRATOR, 'custom')` 会读取 `lang/<语言集>/custom.php`。分组名大小写不敏感，会归一化为小写后再读取语言文件，并同样传给 `defaultMessages()`。

## 基础语义

```php
UserType::names();                 // ['ADMINISTRATOR', 'MODERATOR']
UserType::values();                // [0, 1]
UserType::hasName('ADMINISTRATOR');// true，区分大小写
UserType::hasValue(1);             // true，严格区分类型
UserType::hasValue('1');           // false

UserType::tryFromName('MODERATOR');// UserType::MODERATOR 或 null
UserType::fromValue(1);            // UserType::MODERATOR 或抛 ValueError
UserType::guess('ADMINISTRATOR');  // name 优先
UserType::resolve(1, ResolveMode::VALUE);
UserType::fromValues([0, 1]);
UserType::map();
UserType::valueKey(1);            // 'i:1'
UserType::mapByValueKey();        // ['i:0' => ...]，数字字符串值保留为 's:1' 键

UserType::MODERATOR->is(UserType::MODERATOR);
UserType::MODERATOR->isAny([UserType::ADMINISTRATOR, UserType::MODERATOR]);
```

`map()` 的键遵循 PHP 数组规则，纯数字字符串会被转成整数；需要保留值类型时改用 `mapByValueKey()`，其键由 `valueKey()` 生成（`i:` 整数、`s:` 字符串），歧义值同样会被跳过。

解析策略见 `ResolveMode`：`AUTO`（先 name 再 value）、`NAME`、`VALUE`。

## HttpStatusCode

内置常用 HTTP 状态码，case 采用语义化名称。该枚举不内置文案，默认回退为格式化后的 case 名（如 `Not Found`），需要本地化时在语言包中按 case 名覆盖：

```php
use Initearth\ThinkEnums\HttpStatusCode;

HttpStatusCode::NOT_FOUND->statusClass();   // 4
HttpStatusCode::NOT_FOUND->isClientError(); // true
HttpStatusCode::OK->isSuccess();            // true
HttpStatusCode::FOUND->isRedirect();        // true
HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError(); // true

HttpStatusCode::fromValue(404);             // HttpStatusCode::NOT_FOUND
```

## 重复 backing value

重复值无法按值唯一确定 case：

- `fromValue()` / `guess()` / `resolve()` 抛 `DuplicateValueException`
- `tryFromValue()` / `tryGuess()` / `tryResolve()` 返回 `null`
- `hasValue()` 返回 `false`，`hasAmbiguousValue()` 返回 `true`
- `toSelectArray()` 抛异常，`map()` 跳过歧义值

`DuplicateValueException` 继承自 `\ValueError`，与其它非法值异常一致，可用 `catch (\ValueError)` 统一捕获。

case name 天然唯一，因此重复值的描述可通过语言包或 `defaultMessages()` 中的 case name 键分别指定。

## 与消费方集成

业务代码可只依赖自己的领域接口，由适配层调用本包公开 API：

```php
interface EnumLabeler
{
    public function label(\BackedEnum $case): string;
}

final class ThinkEnumsLabeler implements EnumLabeler
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function label(\BackedEnum $case): string
    {
        return $this->i18n->label($case);
    }
}
```

## 开发

```shell
composer test
```
