# think-enums

PHP 枚举增强工具。原生 `BackedEnum` 负责取值，本包提供语义解析、比较、导出与可替换的描述渲染。业务代码只依赖公开 API；ThinkPHP 相关的 Service、门面、语言包适配集中在集成层。

## 能力一览

- 严格区分 `1` 与 `'1'`，重复 backing value 有一致的异常策略
- 提供 `fromName()` / `fromValue()` / `guess()` / `resolve()` 与对应的 `try*()` 方法
- 提供 `names()` / `values()` / `map()` / `options()` / `labels()` / `toArray()` / `toSelectArray()`
- 描述来源通过 `TranslationProvider` 注入，解析器 `EnumDescriptionResolver` 负责解析与缓存
- 描述缓存是实例状态，可随应用生命周期创建与销毁
- 内置 ThinkPHP 8 适配：Service 自动注册、可选门面、语言包提供器与加载器
- 枚举语义不读取全局助手函数，业务代码不需要依赖容器或门面

## 环境要求

- PHP 8.4+
- `topthink/framework` 8.1+（包内包含 ThinkPHP 适配层）

## 安装

```shell
composer require initearth/think-enums
php think service:discover
php think vendor:publish
```

`service:discover` 根据 `extra.think.services` 注册 `EnumService`；`vendor:publish` 把默认配置复制到宿主项目的 `config/think_enums.php`。不发布配置时，扩展使用内置默认值。

## 公开 API 边界

业务代码可以依赖以下公开 API：

- 契约：`EnhancedEnum`、`ComparableEnum`、`DescribableEnum`、`ExportableEnum`、`ResolvableEnum`、`TranslationProvider`
- 实现入口：`EnumEnhance` trait、`EnumDescriptionResolver`
- 值对象与异常：`ResolveMode`、`DuplicateValueException`、`EnumTranslationKey`
- ThinkPHP 适配：`EnumService`、`EnumDescription` 门面、`ThinkLangProvider`、`EnumLangLoader`

以下类型属于内部实现，不要作为业务层依赖：

- `EnumIndex`：按枚举类缓存元数据，供 trait 内部使用
- `DescriptionCache`：实例级缓存实现，当前作为解析器构造参数，仅在组合根创建
- `tests/` 下的 fixtures 与测试辅助类

公开 API 遵循语义化版本；内部实现不承诺跨版本兼容。

## 定义枚举

枚举必须实现 `EnhancedEnum` 并使用 `EnumEnhance` trait；必须是 `int` 或 `string` backed，unit enum 不受支持。

```php
<?php

namespace App\Enums;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
    case SUBSCRIBER = 2;

    /**
     * @return array<int|string, string>
     */
    protected static function defaultMessages(string $localizationGroup): array
    {
        return [
            0 => '管理员',
            1 => '主持人',
            2 => '订阅用户',
        ];
    }
}
```

`EnhancedEnum` 组合了 `ComparableEnum`、`DescribableEnum`、`ExportableEnum` 与 `ResolvableEnum`。

## 基础语义

```php
UserType::ADMINISTRATOR->value; // 0

UserType::names();  // ['ADMINISTRATOR', 'MODERATOR', 'SUBSCRIBER']
UserType::values(); // [0, 1, 2]

UserType::hasName('MODERATOR'); // true，始终区分大小写
UserType::hasValue(1);          // true
UserType::hasValue('1');        // false，严格匹配类型

UserType::tryFromName('MODERATOR'); // UserType::MODERATOR
UserType::tryFromValue('1');        // null

UserType::fromName('MODERATOR');    // UserType::MODERATOR
UserType::fromValue(1);             // UserType::MODERATOR
UserType::guess('MODERATOR');       // name 优先

UserType::map(); // [0 => UserType::ADMINISTRATOR, 1 => ..., 2 => ...]
```

比较方法接受任意 `BackedEnum`，跨枚举比较返回 `false`：

```php
$case = UserType::MODERATOR;

$case->is(UserType::MODERATOR);                    // true
$case->isNot(UserType::ADMINISTRATOR);             // true
$case->isAny([UserType::SUBSCRIBER, $case]);       // true
```

无效 name 或 value 抛出 `\ValueError`；歧义值抛出 `DuplicateValueException`。

## 解析模式

```php
use Initearth\ThinkEnums\support\enums\ResolveMode;

UserType::resolve('ADMINISTRATOR');             // 自动：先 name，再 value
UserType::resolve(1, ResolveMode::VALUE);       // 仅按 value
UserType::tryResolve(1, ResolveMode::NAME);     // null
UserType::fromValues([0, 1]);                   // [case, case]
```

## 描述解析器

解析器在应用组合根创建，业务代码只接收它：

```php
use Initearth\ThinkEnums\support\i18n\DescriptionCache;
use Initearth\ThinkEnums\support\i18n\EnumDescriptionResolver;
use Initearth\ThinkEnums\support\i18n\ThinkLangProvider;
use think\Container;

/** @var \think\Lang $lang */
$lang = Container::getInstance()->make('lang');

$descriptions = new EnumDescriptionResolver(
    new ThinkLangProvider($lang),
    new DescriptionCache(256)
);
```

`DescriptionCache` 是实例级缓存，`maxEntries` 默认 256。常驻进程中可在任务边界调用 `clear()`，或为不同作用域创建独立解析器。

描述调用与导出：

```php
UserType::MODERATOR->describe($descriptions);           // '主持人'
UserType::MODERATOR->describe($descriptions, 'custom'); // 使用 custom 分组

UserType::labels($descriptions);
// ['ADMINISTRATOR' => '管理员', 'MODERATOR' => '主持人', ...]

UserType::toArray($descriptions);
// [['name' => 'ADMINISTRATOR', 'value' => 0, 'description' => '管理员'], ...]

UserType::options($descriptions);
// [['label' => '管理员', 'value' => 0], ...]

UserType::toSelectArray($descriptions);
// [0 => '管理员', 1 => '主持人', 2 => '订阅用户']
```

`options()` 保留字符串 value 的原始类型；`toSelectArray()` 的纯数字字符串键会被 PHP 转成整数。

未命中翻译时，依次回退到枚举的 `defaultMessages()`，再由 case name 生成文案，例如 `HTTP_NOT_FOUND` → `Http Not Found`。

### 替换翻译来源

实现 `TranslationProvider` 即可接入任意翻译源：

```php
use Initearth\ThinkEnums\support\contracts\TranslationProvider;
use Initearth\ThinkEnums\support\i18n\DescriptionCache;
use Initearth\ThinkEnums\support\i18n\EnumDescriptionResolver;

$provider = new class () implements TranslationProvider {
    public function translate(string $key): ?string
    {
        return null;
    }

    public function cacheKey(): string
    {
        return 'my-source';
    }

    public function identity(): string
    {
        return self::class;
    }
};

$scoped = new EnumDescriptionResolver($provider, new DescriptionCache());
UserType::MODERATOR->describe($scoped);
```

`cacheKey()` 或 `identity()` 变化时，缓存命名空间随之变化，不同翻译来源天然隔离。解析器还提供 `forgetEnum(UserType::class)` 与 `clear()` 用于主动失效。

### 翻译键规则

翻译键格式为：

```text
<分组>.<枚举类名>.i:<整数值>
<分组>.<枚举类名>.s:<字符串值>
```

例如：

```text
enums.App\Enums\UserType.i:1
enums.App\Enums\UserType.s:active
```

重复 backing value 的 case 会在键尾追加 case name。其他包可用 `EnumTranslationKey::forCase()` / `forValue()` / `valueKey()` 生成相同规则的键，用于语言包生成或校验规则。

## ThinkPHP 集成

### Service

`EnumService::register()` 绑定：

- `TranslationProvider`：配置指定的实现，默认 `ThinkLangProvider`
- `DescriptionCache`：按 `think_enums.description_cache.max_entries` 构造
- `think-enums`：`EnumDescriptionResolver`，供门面调用

`boot()` 默认监听 `think\event\HttpEnd`，在请求结束时清理描述缓存，避免常驻进程跨请求污染。配置 `clear_on_http_end` 为 `false` 可关闭该监听。

默认配置：

```php
// config/think_enums.php
return [
    'translation_provider' => \Initearth\ThinkEnums\support\i18n\ThinkLangProvider::class,

    'description_cache' => [
        'max_entries' => 256,
        'clear_on_http_end' => true,
    ],
];
```

### 门面

门面是可选静态代理，适合简单调用；业务逻辑仍推荐注入解析器：

```php
use Initearth\ThinkEnums\facade\EnumDescription;

EnumDescription::describe(UserType::MODERATOR);
EnumDescription::clear();
```

### 语言包

开启 ThinkPHP 分组支持：

```php
// config/lang.php
return [
    'allow_group' => true,
];
```

创建语言包，例如 `lang/zh-cn/enums.php`：

```php
<?php

use App\Enums\UserType;

return [
    'enums' => [
        UserType::class . '.i:0' => '管理员',
        UserType::class . '.i:1' => '主持人',
        UserType::class . '.i:2' => '订阅用户',
    ],
];
```

显式加载语言文件时，使用 `EnumLangLoader`：

```php
use Initearth\ThinkEnums\support\integration\EnumLangLoader;

$loader = new EnumLangLoader($lang, $descriptions);
$loader->load($file);
$loader->discover([$langPath]);
```

加载成功后会清理注入解析器的缓存。

## 重复值与自检

```php
UserType::assertUniqueValues(); // 存在重复 backing value 时抛出 DuplicateValueException
```

重复值存在时：

- `fromValue()` / `guess()` / `resolve()` 抛异常
- `tryFromValue()` / `tryGuess()` / `tryResolve()` 返回 `null`
- `hasValue()` 返回 `false`
- `hasAmbiguousValue()` 返回 `true`
- `toSelectArray()` 抛异常
- `map()` 跳过歧义值
- 翻译键自动追加 case name，保证不同 case 的描述不互相覆盖

## 消费方低耦合接入

消费方包职责边界建议：

- 领域层只定义自己的接口，不出现本包类型
- 基础设施层做唯一适配，引用本包公开 API
- 组合根创建解析器并注入；业务类不 `new` 解析器、不调用门面、不读取配置
- 测试用消费方自己的 fake 实现，不启动 ThinkPHP 或容器

示例：

```php
// 消费方领域层：不 import 本包
interface EnumLabeler
{
    public function label(\BackedEnum $case): string;
}

// 消费方基础设施层：唯一引用本包的地方
final class ThinkEnumsLabeler implements EnumLabeler
{
    public function __construct(
        private EnumDescriptionResolver $resolver,
    ) {
    }

    public function label(\BackedEnum $case): string
    {
        if (!$case instanceof DescribableEnum) {
            throw new \InvalidArgumentException('Unsupported enum');
        }

        return $case->describe($this->resolver);
    }
}
```

组合根：

```php
$resolver = new EnumDescriptionResolver(
    new ThinkLangProvider($lang),
    new DescriptionCache(256)
);

$labeler = new ThinkEnumsLabeler($resolver);
```

业务代码只依赖 `EnumLabeler`。本包类型变化、版本升级或替换描述实现，只影响适配器。

## PHP 8.4 设计要点

- `DescriptionCache::$maxEntries` 使用属性钩子做写入校验，配合 `public private(set)` 限制外部写入
- `EnumDescriptionResolver::$namespace` 是派生属性钩子，替代 `getNamespace()` 样板代码
- `EnumIndex` 以不对称可见性暴露只读元数据属性，替代一组 getter
- `describe()` / `cacheKey()` 参数是 `BackedEnum&DescribableEnum` 交集类型
- `ResolveMode` 与 `match` 统一解析策略
- 枚举语义不依赖全局助手函数；门面仅作为可选静态代理

## 开发

```shell
composer install
composer validate --strict
composer test          # PHPUnit 11
```

CI 位于 `.github/workflows/ci.yml`，在 PHP 8.4 环境执行 Composer 校验与 PHPUnit。

License: MIT
