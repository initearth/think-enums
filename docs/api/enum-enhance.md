# EnumEnhance

`Initearth\ThinkEnums\support\EnumEnhance` 是枚举语义 trait，适用于 `BackedEnum`。

## 基础查询

| 方法 | 返回 | 说明 |
| --- | --- | --- |
| `names()` | `list<string>` | 全部 case name |
| `values()` | `list<int\|string>` | 全部 backing value |
| `hasName(string $name)` | `bool` | 区分大小写 |
| `hasValue(int\|string $value)` | `bool` | 严格区分类型；歧义值返回 `false` |
| `hasAmbiguousValue(int\|string $value)` | `bool` | 是否为重复 backing value |
| `assertUniqueValues()` | `void` | 存在重复值时抛 `DuplicateValueException` |

## 解析

| 方法 | 说明 |
| --- | --- |
| `tryFromName(string $name)` | 按 name 查找，未命中返回 `null` |
| `fromName(string $name)` | 按 name 查找，未命中抛 `ValueError` |
| `tryFromValue(int\|string $value)` | 按 value 查找，未命中返回 `null` |
| `fromValue(int\|string $value)` | 按 value 查找，未命中或歧义时抛异常 |
| `tryGuess(int\|string $key)` | name 优先，其次 value；失败返回 `null` |
| `guess(int\|string $key)` | name 优先，其次 value；失败抛异常 |
| `tryResolve(int\|string $key, ResolveMode $mode)` | 按策略解析；失败返回 `null` |
| `resolve(int\|string $key, ResolveMode $mode)` | 按策略解析；失败抛异常 |
| `fromValues(array $values)` | 批量按 value 解析为 case 列表 |

`ResolveMode` 支持 `AUTO`、`NAME`、`VALUE`，详见[类型与异常](./types.md)。

## 比较与映射

| 方法 | 说明 |
| --- | --- |
| `is(BackedEnum $enum)` | 与另一个 case 全等比较 |
| `isNot(BackedEnum $enum)` | `is()` 的反向 |
| `isAny(array $enums)` | 是否命中列表中的任一 case |
| `valueKey(int\|string $value)` | 生成 `i:1` / `s:1` 形式的类型键 |
| `map()` | 按原始 value 建立 case 映射 |
| `mapByValueKey()` | 按类型键建立 case 映射 |

## 描述与导出

以下方法需要传入 `EnumI18n` 实例：

| 方法 | 说明 |
| --- | --- |
| `label(EnumI18n $i18n, string $group)` | 当前 case 的描述 |
| `labels(EnumI18n $i18n, string $group)` | name => 描述 |
| `options(EnumI18n $i18n, string $group)` | `['label' => ..., 'value' => ...]` 列表，歧义值跳过 |
| `toArray(EnumI18n $i18n, string $group)` | name / value / description 明细 |
| `toSelectArray(EnumI18n $i18n, string $group)` | value => 描述 |
| `toSelectArrayByValueKey(EnumI18n $i18n, string $group)` | 类型键 => 描述 |

`toSelectArray()` 与 `map()` 遵循 PHP 数组键规则；纯数字字符串键会被转成整数。需要保留值类型时使用 `toSelectArrayByValueKey()`。

## 内置文案

```php
public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
```

返回按 case name 索引的兜底文案。默认实现返回空数组。

`defaultGroup()` 返回未显式传 `$group` 时使用的语言分组，默认读取枚举的 `DEFAULT_GROUP` 常量；可由枚举覆写。上述所有需要 `$group` 的方法都会统一使用它。
