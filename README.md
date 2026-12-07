# think-enums

> PHP 枚举增强与多语言描述。

[![Latest Version](https://img.shields.io/packagist/v/initearth/think-enums.svg)](https://packagist.org/packages/initearth/think-enums)
[![Total Downloads](https://img.shields.io/packagist/dt/initearth/think-enums.svg)](https://packagist.org/packages/initearth/think-enums)
[![PHP Version](https://img.shields.io/packagist/php-v/initearth/think-enums.svg)](https://packagist.org/packages/initearth/think-enums)
[![Tests](https://github.com/initearth/think-enums/actions/workflows/ci.yml/badge.svg)](https://github.com/initearth/think-enums/actions/workflows/ci.yml)
[![License](https://img.shields.io/packagist/l/initearth/think-enums.svg)](LICENSE)

---

## 简介

**安装不等于启用。** 安装本包不会自动挂载中间件、注册业务事件或改写用户配置；所有可选能力均由使用者按需开启。

`think-enums` 是面向 ThinkPHP 8.1+ 项目的枚举增强包，在原生 `BackedEnum` 之上补充语义解析、比较与导出能力，并提供可替换的多语言描述服务。业务枚举无需继承基类，只需引入 trait；描述既可通过容器注入，也可通过静态门面获取。

> 本包依赖 `topthink/framework ^8.1`，仅支持 ThinkPHP 8.1+ 项目；非 ThinkPHP 项目无法通过 Composer 安装。

本包不负责定义业务枚举、不接管请求生命周期，也不替代 ThinkPHP 的 `Lang` 配置。

- 语义 API：按 name / value / 自动策略解析，严格区分整数与字符串值
- 安全导出：重复 backing value 检测、类型保留的映射键
- 多语言：语言包、枚举内置文案、case 名三级回退
- 生命周期：描述与语言快照按 LRU 限制，适配常驻进程
- 框架集成：ThinkPHP 服务发现自动注册，可选静态门面

完整文档见 [在线文档](https://initearth.github.io/think-enums/)。

### 文档站开发

```bash
npm install
npm run docs:dev      # http://localhost:5173/think-enums/
npm run docs:build
npm run lint
```

维护说明见 [docs/README.md](docs/README.md)。

## 环境要求

| 项目 | 要求 |
| --- | --- |
| PHP | `^8.4` |
| 框架依赖 | `topthink/framework ^8.1` |
| 扩展 | `ext-mbstring` 为直接依赖；`json`、`ctype` 经 `topthink/framework` 传递依赖 |
| 开发依赖 | `phpunit/phpunit ^11.5` |

## 兼容性

| 依赖组合 | PHP 8.1 | PHP 8.2 | PHP 8.3 | PHP 8.4 |
| --- | :---: | :---: | :---: | :---: |
| `topthink/framework ^8.1` | ❌ | ❌ | ❌ | ✅ |

> ✅ 完整支持　❌ 不支持（PHP 版本由 `composer.json` 约束）

CI 在 PHP 8.4 下分别验证最新依赖与最低依赖；本包不涉及多数据库或多驱动适配。

## 安装

```bash
composer require initearth/think-enums
php think service:discover
```

`EnumService` 由服务发现自动注册，无需发布配置文件。

## 启用指引

安装后按需开启以下能力：

- **语义 API**：在业务枚举中 `use EnumEnhance` trait 即可，无需继承基类或发布配置。
- **多语言描述**：执行 `php think service:discover` 注册 `EnumService`；语言文件按约定放入 `<应用目录>/lang/<语言集>/<分组>.php`。
- **静态门面**：在代码中调用 `EnumLabel::label(...)` 即启用，不调用则不产生任何全局副作用。
- **自定义翻译源**：继承 `EnumI18n` 覆盖 `load()`，并在容器中重新绑定 `EnumI18n::class`。
- **严格缺文案模式**：构造 `EnumI18n` 时传 `missingLabelMode: 'strict'`，缺失文案时抛 `MissingLabelException`。
- **常驻进程缓存清理**：队列/CLI 不会触发 `HttpEnd`，需在任务边界手动调用 `$i18n->clear()`。

## 快速开始

```php
<?php
use Initearth\ThinkEnums\support\EnumEnhance;

require 'vendor/autoload.php';
enum UserType: int
{
    use EnumEnhance;
    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
$case = UserType::fromValue(1);
var_dump($case->name, $case->value);
```

预期输出：

```text
string(9) "MODERATOR"
int(1)
```

## 配置

本包没有可发布配置文件，行为通过枚举定义与容器绑定调整。

| 配置项 | 类型 | 默认值 | 说明 |
| --- | --- | --- | --- |
| 语言目录 | `string` | `<应用目录>/lang` | 通过 `lang.lang_path` 或重新绑定 `EnumI18n` 修改 |
| 默认分组 | `string` | `enums` | `EnhancedEnum::DEFAULT_GROUP` |
| 描述缓存上限 | `int` | `256` | `EnumI18n` 构造参数 `$maxEntries`，实例内 LRU 淘汰 |
| 语言快照上限 | `int` | `32` | `EnumI18n` 构造参数 `$maxSnapshots`，实例内 LRU 淘汰 |
| 缺文案策略 | `string` | `fallback` | 构造参数 `$missingLabelMode`，可设 `strict` |
| 自动清理 | `bool` | 启用 | `EnumService` 在 `HttpEnd` 清理容器实例 |

## 进阶用法

### 公开 API

| 类型 | FQCN |
| --- | --- |
| `EnumEnhance` | `Initearth\ThinkEnums\support\EnumEnhance` |
| `EnhancedEnum` | `Initearth\ThinkEnums\contract\EnhancedEnum` |
| `EnumLabeler` | `Initearth\ThinkEnums\contract\EnumLabeler` |
| `EnumI18n` | `Initearth\ThinkEnums\i18n\EnumI18n` |
| `EnumLabel` | `Initearth\ThinkEnums\facade\EnumLabel` |
| `EnumService` | `Initearth\ThinkEnums\service\EnumService` |
| `HttpStatusCode` | `Initearth\ThinkEnums\enums\HttpStatusCode` |
| `ResolveMode` | `Initearth\ThinkEnums\enums\ResolveMode` |
| `DuplicatePolicy` | `Initearth\ThinkEnums\enums\DuplicatePolicy` |
| `DuplicateValueException` | `Initearth\ThinkEnums\exception\DuplicateValueException` |
| `ThinkEnumsException` | `Initearth\ThinkEnums\exception\ThinkEnumsException` |
| `MissingLabelException` | `Initearth\ThinkEnums\exception\MissingLabelException` |
| `InvalidTranslationEntryException` | `Initearth\ThinkEnums\exception\InvalidTranslationEntryException` |

`internal/` 下的类型属于内部实现，不承诺跨版本兼容。

### 定义枚举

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

`defaultMessages()` 可选，trait 默认返回空数组。描述解析优先级为：

1. 当前语言集的语言包
2. `defaultMessages()` 中按 case name 的文案
3. 格式化后的 case 名（`NOT_FOUND` → `Not Found`）

`$group` 传入时已归一化为小写，可按分组返回不同文案。`defaultMessages()` 的 case 键大小写不敏感（精确匹配优先），与语言包规则一致。

需要区分「配置了文案」与「仅靠 case 名回退」时，用 `tryLabel()`：它在语言包与内置文案均未命中时返回 `null`，且不受严格模式影响。

```php
$label = $i18n->tryLabel(UserType::ADMINISTRATOR); // 有文案返回文案，否则 null
```

### 多语言

#### 语言文件

语言文件默认位于 `<应用目录>/lang/<语言集>/<分组>.php`，默认分组为 `enums`。注意 ThinkPHP 自带语言包使用 `<应用目录>/lang/<语言集>.php` 扁平结构，两者是并存的两套文件：

```php
// lang/zh-cn/enums.php
use App\Enums\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR'     => '主持人',
    ],
];
```

```php
// lang/en/enums.php
use App\Enums\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => 'Administrator',
        'MODERATOR'     => 'Moderator',
    ],
];
```

键格式为 `<枚举类名> => [<case name> => 文案]`，大小写不敏感。优先按完整类名匹配，未命中时回退到短类名。不同命名空间下的同名短类建议使用完整类名键区分。

#### 分组

自定义分组作为第二个参数传入：

```php
$i18n->label(UserType::ADMINISTRATOR, 'custom'); // 读取 <语言路径>/<语言集>/custom.php
```

分组名大小写不敏感，会统一转小写后读取文件并传给 `defaultMessages()`。

#### 语言集与校验

语言集来自 ThinkPHP 的 `Lang::getLangSet()`，`?lang=en`、请求头、Cookie 等侦测机制沿用框架配置。语言集与分组名只允许字母、数字、`-`、`_`，其它字符会抛 `InvalidArgumentException`，避免路径穿越。

#### 自定义路径或翻译源

默认语言路径为 ThinkPHP 应用目录下的 `lang/`（通常是 `app/lang/`）。可通过 `config/lang.php` 的 `lang_path` 覆盖；也支持顶层 `lang_path` 配置：

```php
// config/lang.php
return [
    'lang_path' => root_path() . 'resources' . DIRECTORY_SEPARATOR . 'lang',
];
```

服务绑定会优先读取该配置；若需要完全自定义加载逻辑，可重新绑定容器：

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

#### 缓存与生命周期

`EnumI18n` 在首次读取时懒加载语言文件，并按当前语言集缓存：

- 描述结果缓存上限 256 条，语言文件快照上限 32 份，均按 LRU 淘汰
- `clear()` 同时清空描述缓存与文件快照

`EnumService` 仅在容器实例确实被创建过时，于 `HttpEnd` 触发清理。队列、CLI 等常驻进程不会收到 `HttpEnd`，需在任务边界手动调用：

```php
$i18n->clear();
```

自行 `new EnumI18n(...)` 的实例同样不受服务管理。继承后若仍希望自动清理，请把子类绑定到 `EnumI18n::class` 键。

### 描述与导出

```php
UserType::labels($i18n);                  // ['ADMINISTRATOR' => '管理员', ...]
UserType::options($i18n);                 // [['label' => '管理员', 'value' => 0], ...]
UserType::toArray($i18n);                 // [['name' => 'ADMINISTRATOR', 'value' => 0, 'description' => '管理员'], ...]
UserType::toSelectArray($i18n);           // [0 => '管理员', ...]
UserType::toSelectArrayByValueKey($i18n); // ['i:0' => '管理员', ...]
```

`toSelectArray()` 与 `map()` 遵循 PHP 数组键规则，纯数字字符串会被转成整数键。需要保留值类型时使用 `toSelectArrayByValueKey()`，其键由 `valueKey()` 生成。

### 解析与比较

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

### 重复 backing value

重复值无法按值唯一确定 case，相关行为如下：

- `fromValue()` / `guess()` / `resolve()` 抛 `DuplicateValueException`
- `tryFromValue()` / `tryGuess()` / `tryResolve()` 返回 `null`
- `hasValue()` 返回 `false`，`hasAmbiguousValue()` 返回 `true`
- `fromValues()` 遇到歧义值时立即中断，并保留此前已聚合的非法值信息
- `DuplicatePolicy` 统一导出策略，默认值保持既有行为：

| 方法 | 默认策略 | 说明 |
| --- | --- | --- |
| `map()` / `mapByValueKey()` / `options()` | `SKIP` | 跳过歧义值 |
| `labels()` / `toArray()` | `KEEP` | 保留全部 case |
| `toSelectArray()` / `toSelectArrayByValueKey()` | `THROW` | 抛 `DuplicateValueException` |

- `mapStrict()` / `optionsStrict()` 等价于传入 `THROW`；也可向导出方法显式传策略覆盖默认行为

`DuplicateValueException` 继承自 `\ValueError`，可用 `catch (\ValueError)` 统一捕获。启动时可自检：

```php
UserType::assertUniqueValues();
```

case name 天然唯一，因此重复值的描述仍可通过语言包或 `defaultMessages()` 按 case name 分别指定。

### HttpStatusCode

内置常用 HTTP 状态码，case 使用语义化名称。该枚举内置常用状态码的中文文案，未在语言包中覆盖的 case 回退到内置文案，其余 case 回退为格式化后的 case 名；需要其它语言时在语言包中按 case 名覆盖即可：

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

### 与消费方解耦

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

### ThinkPHP 8.1 示例

完整可复制文件位于 `examples/`，包含枚举、语言包、控制器、路由、静态门面、自定义语言路径与队列缓存清理。文件映射与接入步骤见 `examples/README.md`。

## 测试

```bash
composer check
```

`composer check` 依次运行 `composer validate --strict`、CHANGELOG 同步检查、公开 API 清单检查、PHPUnit、API 文档检查、文档 PHP 代码块检查、PHPStan 与 Pint；测试不需要额外数据库或服务端环境。单项命令为 `composer test`、`composer changelog:check`、`composer public-api:check`、`composer api:check`、`composer docs:php:check`、`composer analyse`、`composer style:check`。

其中 `api:check` 比对公开方法签名、默认值与枚举成员，`docs:php:check` 校验 Markdown 中的 PHP 代码块语法。

## 常见问题

### 安装后项目行为会改变吗？

不会。本包不挂载全局中间件、不监听业务事件、不改写配置。`EnumService` 仅在 `HttpEnd` 时清理本包自身的语言缓存，不涉及业务逻辑。

### 多语言描述没有生效？

确认已执行 `php think service:discover`，且语言文件位于 `<应用目录>/lang/<语言集>/<分组>.php`。ThinkPHP 自带的扁平语言包（`lang/<语言集>.php`）与本包的分组语言包是并存的两套文件。

### 队列或 CLI 中缓存会一直增长吗？

`HttpEnd` 事件在队列和 CLI 中不会触发，需在任务边界手动调用 `$i18n->clear()`。自行 `new EnumI18n(...)` 的实例同样不受服务自动清理管理。

### 数字字符串值被转成整数键？

PHP 数组会把纯数字字符串键转成整数。需要保留值类型时，使用 `toSelectArrayByValueKey()` 或 `mapByValueKey()`，它们通过 `i:` / `s:` 前缀保留类型。

### 能否脱离 ThinkPHP 使用？

语义 API（`names()`、`values()`、`fromValue()` 等）不依赖框架容器，可独立调用；多语言描述依赖 `think\Lang` 与 `topthink/framework`，需要在 ThinkPHP 项目中使用。

## 贡献

欢迎提交 Issue 与 Pull Request。提交前请运行：

```bash
composer check
```

文档或前端改动还需运行 `npm run check`。PR 标题建议使用 Conventional Commits 前缀，并按变更类型添加 `feat`、`fix`、`docs`、`chore`、`ci`、`deps`、`perf` 或 `refactor` 标签；无需进入发布说明时添加 `skip-changelog`，显式提升版本时使用 `minor` 或 `major`。

## 变更日志

本项目维护根目录 [CHANGELOG.md](CHANGELOG.md)，版本变更记录以该文件为准，并遵循 [Semantic Versioning](https://semver.org/lang/zh-CN/)。发布说明同步到 [GitHub Releases](https://github.com/initearth/think-enums/releases) 与文档站版本说明。

## 安全披露

发现安全问题请勿公开提交 Issue，请通过 [GitHub Security Advisory](https://github.com/initearth/think-enums/security/advisories/new) 私下报告。

## License

MIT，详见 [LICENSE](LICENSE)。
