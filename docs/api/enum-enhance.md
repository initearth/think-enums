---
description: EnumEnhance trait 的查询、解析、比较、描述与导出方法参考。
---

# EnumEnhance

`Initearth\ThinkEnums\support\EnumEnhance` 是枚举语义 trait，适用于 `BackedEnum`。

## 基础查询

| 方法 | 说明 |
| --- | --- |
| `names(): array` | 全部 case name（`list<string>`） |
| `values(): array` | 全部 backing value（`list<int\|string>`） |
| `hasName(string $name): bool` | 区分大小写 |
| `hasValue(int\|string $value): bool` | 严格区分类型；歧义值返回 `false` |
| `hasAmbiguousValue(int\|string $value): bool` | 是否为重复 backing value |
| `assertUniqueValues(): void` | 存在重复值时抛 `DuplicateValueException` |
| `defaultGroup(): string` | 当前枚举使用的默认语言分组，可由枚举覆写 |

## 解析

| 方法 | 说明 |
| --- | --- |
| `tryFromName(string $name): ?static` | 按 name 查找，未命中返回 `null` |
| `fromName(string $name): static` | 按 name 查找，未命中抛 `ValueError` |
| `tryFromValue(int\|string $value): ?static` | 按 value 查找，未命中返回 `null` |
| `fromValue(int\|string $value): static` | 按 value 查找，未命中或歧义时抛异常 |
| `tryGuess(int\|string $key): ?static` | name 优先，其次 value；失败返回 `null` |
| `guess(int\|string $key): static` | 与 `resolve(AUTO)` 共用失败路径 |
| `tryResolve(int\|string $key, ResolveMode $mode = ResolveMode::AUTO): ?static` | 按策略解析；失败返回 `null` |
| `resolve(int\|string $key, ResolveMode $mode = ResolveMode::AUTO): static` | 按策略解析；失败抛异常 |
| `fromValues(array $values): array` | 批量按 value 解析；遇到歧义值时保留此前聚合的非法值信息 |

`ResolveMode` 支持 `AUTO`、`NAME`、`VALUE`，详见[类型与异常](./types.md)。

## 比较与映射

| 方法 | 说明 |
| --- | --- |
| `is(BackedEnum $enum): bool` | 与另一个 case 全等比较 |
| `isNot(BackedEnum $enum): bool` | `is()` 的反向 |
| `isAny(array $enums): bool` | 是否命中列表中的任一 case |
| `valueKey(int\|string $value): string` | 生成 `i:1` / `s:1` 形式的类型键 |
| `map(DuplicatePolicy $policy = DuplicatePolicy::SKIP): array` | 按原始 value 建立 case 映射 |
| `mapStrict(): array` | 等价于 `map(DuplicatePolicy::THROW)` |
| `mapByValueKey(DuplicatePolicy $policy = DuplicatePolicy::SKIP): array` | 按类型键建立 case 映射 |

## 描述与导出

以下方法需要传入 `EnumI18n` 实例：

| 方法 | 说明 |
| --- | --- |
| `label(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP): string` | 当前 case 的描述 |
| `labels(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP, DuplicatePolicy $policy = DuplicatePolicy::KEEP): array` | name => 描述 |
| `toArray(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP, DuplicatePolicy $policy = DuplicatePolicy::KEEP): array` | name / value / description 明细 |
| `options(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP, DuplicatePolicy $policy = DuplicatePolicy::SKIP): array` | `['label' => ..., 'value' => ...]` 列表 |
| `optionsStrict(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP): array` | 等价于传入 `DuplicatePolicy::THROW` |
| `toSelectArray(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP, DuplicatePolicy $policy = DuplicatePolicy::THROW): array` | value => 描述 |
| `toSelectArrayByValueKey(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP, DuplicatePolicy $policy = DuplicatePolicy::THROW): array` | 类型键 => 描述 |

`DuplicatePolicy` 统一导出时的歧义值处理：`SKIP` 跳过歧义 case，`KEEP` 保留全部 case，`THROW` 抛 `DuplicateValueException`。各方法默认值保持既有行为，详见[类型与异常](./types.md)。

`toSelectArray()` 与 `map()` 遵循 PHP 数组键规则；纯数字字符串键会被转成整数。需要保留值类型时使用 `toSelectArrayByValueKey()`。

## 内置文案

```php
public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array;
```

返回按 case name 索引的兜底文案。默认实现返回空数组。

未显式传 `$group` 时，`defaultGroup()` 返回的语言分组由枚举的 `DEFAULT_GROUP` 常量决定；枚举可直接覆写该方法。上述所有带 `$group` 参数的方法都会统一使用它。
