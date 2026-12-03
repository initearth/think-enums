# think-enums

PHP 枚举增强工具，内置 ThinkPHP 8 多语言适配。原生 `BackedEnum` 负责取值，本包补充语义解析、比较、导出与可替换的多语言描述。

- 无需继承基类，`use EnumEnhance` 即可获得全部能力
- 支持按 name / value / 自动猜测三种解析方式，严格区分整数与字符串值
- 内置重复 backing value 检测，避免歧义解析
- 语言包、枚举内置文案、case 名三级回退
- 描述缓存与语言文件快照按 LRU 限制，适配常驻进程
- 通过 ThinkPHP 服务发现自动注册，可选静态门面

## 环境要求

- PHP 8.4+
- `topthink/framework` 8.1+

## 安装

```shell
composer require initearth/think-enums
php think service:discover
```

`EnumService` 由服务发现自动注册，无需发布配置文件。

## 快速开始

```php
use Initearth\ThinkEnums\support\EnumEnhance;

enum UserType: int
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
```

在 `<项目根>/lang/zh-cn/enums.php` 中提供文案：

```php
use App\Enums\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR' => '主持人',
    ],
];
```

使用时注入 `EnumI18n`：

```php
use Initearth\ThinkEnums\i18n\EnumI18n;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function index()
    {
        return json([
            'label'   => UserType::ADMINISTRATOR->label($this->i18n),
            'labels'  => UserType::labels($this->i18n),
            'options' => UserType::options($this->i18n),
        ]);
    }
}
```

也可以使用静态门面（需服务注册完成）：

```php
use Initearth\ThinkEnums\facade\EnumLabel;

EnumLabel::label(UserType::ADMINISTRATOR);
```

## 公开 API

- `EnumEnhance`：枚举语义 trait
- `EnhancedEnum`：可选契约，用于类型约束与 `instanceof` 判断
- `EnumI18n`：多语言核心服务
- `EnumLabel`：可选静态门面
- `EnumService`：ThinkPHP 服务
- `HttpStatusCode`：内置 HTTP 状态码枚举
- `ResolveMode`：解析策略
- `DuplicateValueException`：重复 backing value 异常

`internal/` 下的类型属于内部实现，不承诺跨版本兼容。

## 定义枚举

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
            'MODERATOR' => '主持人',
        ];
    }
}
```

`defaultMessages()` 可选：trait 默认返回空数组。描述解析优先级为：

1. 当前语言集的语言包
2. `defaultMessages()` 中按 case name 的文案
3. 格式化后的 case 名（`NOT_FOUND` → `Not Found`）

`defaultMessages()` 收到的 `$group` 已归一化为小写，可按分组返回不同文案。

## 多语言

### 语言文件

语言文件位于 `<项目根>/lang/<语言集>/<分组>.php`，默认分组为 `enums`：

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
use App\Enums\UserType;

return [
    UserType::class => ['ADMINISTRATOR' => '管理员'], // 完整类名，推荐
    'UserType'      => ['MODERATOR' => '主持人'],      // 短类名兜底
];
```

不同命名空间下的同名短类（如 `App\UserType` 与 `Admin\UserType`）建议使用完整类名键区分。

### 分组

自定义分组作为第二个参数传入：

```php
$i18n->label(UserType::ADMINISTRATOR, 'custom'); // 读取 lang/<语言集>/custom.php
```

分组名大小写不敏感，会统一转小写后读取文件并传给 `defaultMessages()`。

### 语言集与校验

语言集来自 ThinkPHP 的 `Lang::getLangSet()`，`?lang=en`、请求头、Cookie 等侦测机制沿用框架配置。

语言集与分组名只允许字母、数字、`-`、`_`，其它字符会抛 `InvalidArgumentException`，避免路径穿越。

### 自定义路径或翻译源

默认语言路径为项目根目录下的 `lang/`。需要自定义时重新绑定容器：

```php
$this->app->instance(EnumI18n::class, new EnumI18n(
    $this->app->make('lang'),
    $this->app->getRootPath() . 'resources' . DIRECTORY_SEPARATOR . 'lang'
));
```

需要接入数据库、Redis 等翻译源时，继承 `EnumI18n` 并覆盖：

```php
protected function load(string $langset, string $group): array
{
    // 返回 ['类名或短类名' => ['CASE_NAME' => '文案']]
    return [];
}
```

### 缓存与生命周期

`EnumI18n` 在首次读取时懒加载语言文件，并按当前语言集缓存：

- 描述结果缓存上限 256 条，语言文件快照上限 32 份，均按 LRU 淘汰
- `clear()` 同时清空描述缓存与文件快照

`EnumService` 会在 `HttpEnd` 时清理容器中的实例，但仅在该实例确实被创建过时触发。队列、CLI 等常驻进程不会收到 `HttpEnd`，需要在任务边界手动调用：

```php
$i18n->clear();
```

自行 `new EnumI18n(...)` 的实例同样不受服务管理。继承后若仍希望自动清理，请把子类绑定到 `EnumI18n::class` 键。

## 描述与导出

```php
UserType::labels($i18n);                  // ['ADMINISTRATOR' => '管理员', ...]
UserType::options($i18n);                 // [['label' => '管理员', 'value' => 0], ...]
UserType::toArray($i18n);                 // [['name' => 'ADMINISTRATOR', 'value' => 0, 'description' => '管理员'], ...]
UserType::toSelectArray($i18n);           // [0 => '管理员', ...]
UserType::toSelectArrayByValueKey($i18n); // ['i:0' => '管理员', ...]
```

`toSelectArray()` 与 `map()` 一样遵循 PHP 数组键规则，纯数字字符串会被转成整数键。需要保留值类型时使用 `toSelectArrayByValueKey()`，其键由 `valueKey()` 生成。

## 解析与比较

```php
UserType::names();                  // ['ADMINISTRATOR', 'MODERATOR']
UserType::values();                 // [0, 1]
UserType::hasName('MODERATOR');     // true，区分大小写
UserType::hasValue(1);              // true，严格区分类型
UserType::hasValue('1');            // false

UserType::tryFromName('MODERATOR'); // UserType::MODERATOR 或 null
UserType::fromName('MODERATOR');    // UserType::MODERATOR 或抛 ValueError
UserType::tryFromValue(1);          // UserType::MODERATOR 或 null
UserType::fromValue(1);             // UserType::MODERATOR 或抛 ValueError
UserType::tryGuess('MODERATOR');    // name 优先，其次 value
UserType::guess(1);
UserType::fromValues([0, 1]);       // list<UserType>

UserType::tryResolve(1, ResolveMode::VALUE);
UserType::resolve(1, ResolveMode::VALUE);

UserType::valueKey(1);              // 'i:1'
UserType::map();                    // [0 => UserType::ADMINISTRATOR, ...]
UserType::mapByValueKey();          // ['i:0' => UserType::ADMINISTRATOR, ...]

UserType::MODERATOR->is(UserType::MODERATOR);
UserType::MODERATOR->isNot(UserType::ADMINISTRATOR);
UserType::MODERATOR->isAny([UserType::ADMINISTRATOR, UserType::MODERATOR]);
```

`ResolveMode` 提供三种策略：

- `AUTO`：先按 name，再按 value
- `NAME`：仅按 name，且要求输入为字符串
- `VALUE`：仅按 backing value，严格区分类型

## 重复 backing value

重复值无法按值唯一确定 case，相关行为如下：

- `fromValue()` / `guess()` / `resolve()` 抛 `DuplicateValueException`
- `tryFromValue()` / `tryGuess()` / `tryResolve()` 返回 `null`
- `hasValue()` 返回 `false`，`hasAmbiguousValue()` 返回 `true`
- `toSelectArray()` / `toSelectArrayByValueKey()` 抛异常
- `map()` / `mapByValueKey()` 跳过歧义值

`DuplicateValueException` 继承自 `\ValueError`，与其它非法值异常一致，可以用 `catch (\ValueError)` 统一捕获。

需要在启动时自检枚举定义，可调用：

```php
UserType::assertUniqueValues();
```

case name 天然唯一，因此重复值的描述仍可通过语言包或 `defaultMessages()` 按 case name 分别指定。

## HttpStatusCode

内置常用 HTTP 状态码，case 使用语义化名称。该枚举不内置文案，默认回退为格式化后的 case 名，本地化交由语言包：

```php
use Initearth\ThinkEnums\enums\HttpStatusCode;

HttpStatusCode::NOT_FOUND->statusClass();               // 4
HttpStatusCode::NOT_FOUND->isClientError();             // true
HttpStatusCode::OK->isSuccess();                        // true
HttpStatusCode::FOUND->isRedirect();                    // true
HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError(); // true

HttpStatusCode::fromValue(404);                         // HttpStatusCode::NOT_FOUND
```

## 与消费方解耦

业务代码可只依赖自己的领域接口，由适配层调用本包 API：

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

这样领域层无需感知 ThinkPHP 或本包的具体实现。

## 开发

```shell
composer test
```
