<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\support;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\enums\DuplicatePolicy;
use Initearth\ThinkEnums\enums\ResolveMode;
use Initearth\ThinkEnums\exception\DuplicateValueException;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\internal\EnumIndex;

/**
 * 枚举语义 trait：解析、比较、导出与描述。
 *
 * @property-read string     $name
 * @property-read int|string $value
 *
 * @method static list<static> cases()
 */
trait EnumEnhance
{
    /**
     * 枚举内置文案，按 case name 索引，优先级低于语言包、高于 name 回退。
     *
     * @return array<string, string>
     */
    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return [];
    }

    /**
     * 当前枚举使用的默认语言分组，可由枚举覆写。
     */
    public static function defaultGroup(): string
    {
        return EnumIndex::defaultGroup(static::class);
    }

    /**
     * 返回当前 case 的描述文案。
     */
    public function label(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP): string
    {
        self::assertSupported();

        return $i18n->label($this, self::normalizeGroup($group));
    }

    /**
     * 与另一个枚举实例比较；跨枚举比较返回 false。
     */
    public function is(\BackedEnum $enum): bool
    {
        self::assertSupported();

        return $this === $enum;
    }

    public function isNot(\BackedEnum $enum): bool
    {
        return !$this->is($enum);
    }

    /**
     * @param list<\BackedEnum> $enums
     */
    public function isAny(array $enums): bool
    {
        self::assertSupported();

        return array_any($enums, fn (\BackedEnum $enum): bool => $this === $enum);
    }

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return EnumIndex::forClass(static::class)->names;
    }

    /**
     * @return list<int|string>
     */
    public static function values(): array
    {
        return EnumIndex::forClass(static::class)->values;
    }

    /**
     * 枚举 case 名是标识符，始终区分大小写。
     */
    public static function hasName(string $name): bool
    {
        return EnumIndex::forClass(static::class)->caseByName($name) !== null;
    }

    /**
     * 严格匹配类型；歧义值返回 false，可用 hasAmbiguousValue() 单独判断。
     */
    public static function hasValue(int|string $value): bool
    {
        return EnumIndex::forClass(static::class)->caseByValue($value) !== null;
    }

    /**
     * 判断给定值是否命中多个 case（重复 backing value）。
     */
    public static function hasAmbiguousValue(int|string $value): bool
    {
        return EnumIndex::forClass(static::class)->hasDuplicateValue($value);
    }

    /**
     * 供测试或启动自检使用：枚举定义中存在重复 backing value 时抛出异常。
     */
    public static function assertUniqueValues(): void
    {
        $index = EnumIndex::forClass(static::class);
        if ($index->hasDuplicates) {
            throw DuplicateValueException::forEnum(static::class, $index->duplicateValues, $index->duplicateCaseNames);
        }
    }

    public static function tryFromName(string $name): ?static
    {
        self::assertSupported();

        /** @var static|null $case */
        $case = EnumIndex::forClass(static::class)->caseByName($name);

        return $case;
    }

    public static function tryFromValue(int|string $value): ?static
    {
        self::assertSupported();

        /** @var static|null $case */
        $case = EnumIndex::forClass(static::class)->caseByValue($value);

        return $case;
    }

    /**
     * 先按 name 匹配，再按 value 匹配；name 优先。
     */
    public static function tryGuess(int|string $key): ?static
    {
        return (is_string($key) ? self::tryFromName($key) : null)
            ?? self::tryFromValue($key);
    }

    /**
     * @throws \ValueError 名称不存在时抛出
     */
    public static function fromName(string $name): static
    {
        return self::tryFromName($name)
            ?? throw new \ValueError("$name is not a valid backing name for enum \"" . static::class . '"');
    }

    /**
     * @throws \ValueError             值不存在时抛出
     * @throws DuplicateValueException 值存在歧义时抛出
     */
    public static function fromValue(int|string $value): static
    {
        if (self::hasAmbiguousValue($value)) {
            throw DuplicateValueException::forValue(static::class, $value);
        }

        return self::tryFromValue($value)
            ?? throw new \ValueError("$value is not a valid backing value for enum \"" . static::class . '"');
    }

    /**
     * 先按 name、再按 value 实例化 case，name 优先。
     *
     * 与 resolve(AUTO) 共用失败路径和异常文案。
     *
     * @throws \ValueError             未匹配时抛出
     * @throws DuplicateValueException 值存在歧义时抛出
     */
    public static function guess(int|string $key): static
    {
        return self::resolve($key, ResolveMode::AUTO);
    }

    public static function tryResolve(int|string $key, ResolveMode $mode = ResolveMode::AUTO): ?static
    {
        return match ($mode) {
            ResolveMode::NAME  => is_string($key) ? self::tryFromName($key) : null,
            ResolveMode::VALUE => self::tryFromValue($key),
            ResolveMode::AUTO  => self::tryGuess($key),
        };
    }

    /**
     * @throws \ValueError             未匹配或 NAME 模式收到非字符串时抛出
     * @throws DuplicateValueException 值存在歧义时抛出
     */
    public static function resolve(int|string $key, ResolveMode $mode = ResolveMode::AUTO): static
    {
        if ($mode === ResolveMode::NAME && !is_string($key)) {
            throw new \ValueError("Name must be a string for enum \"" . static::class . '"');
        }

        return self::tryResolve($key, $mode) ?? self::resolveFailure($key, $mode);
    }

    private static function resolveFailure(int|string $key, ResolveMode $mode): never
    {
        if ($mode !== ResolveMode::NAME && self::hasAmbiguousValue($key)) {
            throw DuplicateValueException::forValue(static::class, $key);
        }

        throw new \ValueError("$key is illegal for enum \"" . static::class . '"');
    }

    /**
     * 批量按 backing value 实例化；普通非法值聚合报告，歧义值立即中断。
     *
     * 遇到歧义值时会保留此前已聚合的非法值信息。
     *
     * @param list<mixed> $values 只接受 int|string，其它类型会聚合为错误
     *
     * @return list<static>
     *
     * @throws \ValueError             存在非法值时抛出
     * @throws DuplicateValueException 值存在歧义时抛出
     */
    public static function fromValues(array $values): array
    {
        $cases = [];
        $errors = [];

        foreach ($values as $value) {
            if (!is_int($value) && !is_string($value)) {
                $errors[] = get_debug_type($value) . ' is not a valid backing value';
                continue;
            }

            if (self::hasAmbiguousValue($value)) {
                throw DuplicateValueException::forValue(
                    static::class,
                    $value,
                    $errors === [] ? '' : 'Other invalid values: ' . implode('; ', $errors)
                );
            }

            $case = self::tryFromValue($value);
            if ($case === null) {
                $errors[] = get_debug_type($value) . ' ' . var_export($value, true) . ' is not a valid backing value';
                continue;
            }

            $cases[] = $case;
        }

        if ($errors !== []) {
            throw new \ValueError(sprintf(
                'Invalid backing values for enum "%s": %s',
                static::class,
                implode('; ', $errors)
            ));
        }

        return $cases;
    }

    /**
     * 用 i:/s: 前缀区分整数与字符串 backing value，避免 PHP 数组键转型。
     */
    public static function valueKey(int|string $value): string
    {
        return EnumIndex::valueKey($value);
    }

    /**
     * 按值建立 case 映射；纯数字字符串键会被 PHP 转为整数。
     *
     * 需要保留值类型时改用 mapByValueKey()。
     *
     * @return array<int|string, static>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function map(DuplicatePolicy $policy = DuplicatePolicy::SKIP): array
    {
        /** @var array<int|string, static> $mapped */
        $mapped = self::mapCases(
            static fn (\BackedEnum $case): array => [$case->value, $case],
            self::casesForPolicy($policy),
        );

        return $mapped;
    }

    /**
     * map() 的严格版本：等价于 map(DuplicatePolicy::THROW)。
     *
     * @return array<int|string, static>
     *
     * @throws DuplicateValueException
     */
    public static function mapStrict(): array
    {
        return self::map(DuplicatePolicy::THROW);
    }

    /**
     * 按带类型的值键建立 case 映射，数字字符串不会被转为整数键。
     *
     * 键格式与 valueKey() 一致（'i:1' 或 's:1'）。
     *
     * @return array<string, static>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function mapByValueKey(DuplicatePolicy $policy = DuplicatePolicy::SKIP): array
    {
        /** @var array<string, static> $mapped */
        $mapped = self::mapCases(
            static fn (\BackedEnum $case): array => [self::valueKey($case->value), $case],
            self::casesForPolicy($policy),
        );

        return $mapped;
    }

    /**
     * 返回 case 名称到描述的映射。
     *
     * @return array<string, string>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function labels(
        EnumI18n $i18n,
        string $group = EnhancedEnum::DEFAULT_GROUP,
        DuplicatePolicy $policy = DuplicatePolicy::KEEP
    ): array {
        $group = self::normalizeGroup($group);

        /** @var array<string, string> $labels */
        $labels = self::mapCases(
            static fn (\BackedEnum $case): array => [$case->name, $i18n->label($case, $group)],
            self::casesForPolicy($policy),
        );

        return $labels;
    }

    /**
     * 返回适合文档展示的 case 明细列表。
     *
     * @return list<array{name: string, value: int|string, description: string}>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function toArray(
        EnumI18n $i18n,
        string $group = EnhancedEnum::DEFAULT_GROUP,
        DuplicatePolicy $policy = DuplicatePolicy::KEEP
    ): array {
        $group = self::normalizeGroup($group);

        /** @var list<array{name: string, value: int|string, description: string}> $rows */
        $rows = self::mapCases(
            static fn (\BackedEnum $case): array => [null, [
                'name'        => $case->name,
                'value'       => $case->value,
                'description' => $i18n->label($case, $group),
            ]],
            self::casesForPolicy($policy),
        );

        return $rows;
    }

    /**
     * 面向前端组件的 label/value 列表，保留原始 value 类型。
     *
     * @return list<array{label: string, value: int|string}>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function options(
        EnumI18n $i18n,
        string $group = EnhancedEnum::DEFAULT_GROUP,
        DuplicatePolicy $policy = DuplicatePolicy::SKIP
    ): array {
        $group = self::normalizeGroup($group);

        /** @var list<array{label: string, value: int|string}> $options */
        $options = self::mapCases(
            static fn (\BackedEnum $case): array => [null, [
                'label' => $i18n->label($case, $group),
                'value' => $case->value,
            ]],
            self::casesForPolicy($policy),
        );

        return $options;
    }

    /**
     * options() 的严格版本：等价于 options(..., DuplicatePolicy::THROW)。
     *
     * @return list<array{label: string, value: int|string}>
     *
     * @throws DuplicateValueException
     */
    public static function optionsStrict(EnumI18n $i18n, string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return self::options($i18n, $group, DuplicatePolicy::THROW);
    }

    /**
     * 注意：PHP 数组会把纯数字字符串键转成整数，键类型可能与 $case->value 不同。
     *
     * 需要保留值类型时改用 toSelectArrayByValueKey()。
     *
     * @return array<int|string, string>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function toSelectArray(
        EnumI18n $i18n,
        string $group = EnhancedEnum::DEFAULT_GROUP,
        DuplicatePolicy $policy = DuplicatePolicy::THROW
    ): array {
        $group = self::normalizeGroup($group);

        /** @var array<int|string, string> $mapped */
        $mapped = self::mapCases(
            static fn (\BackedEnum $case): array => [$case->value, $i18n->label($case, $group)],
            self::casesForPolicy($policy),
        );

        return $mapped;
    }

    /**
     * 与 toSelectArray() 类似，但键由 valueKey() 生成，数字字符串值不会被转成整数。
     *
     * @return array<string, string>
     *
     * @throws DuplicateValueException 策略为 THROW 且存在重复值时抛出
     */
    public static function toSelectArrayByValueKey(
        EnumI18n $i18n,
        string $group = EnhancedEnum::DEFAULT_GROUP,
        DuplicatePolicy $policy = DuplicatePolicy::THROW
    ): array {
        $group = self::normalizeGroup($group);

        /** @var array<string, string> $mapped */
        $mapped = self::mapCases(
            static fn (\BackedEnum $case): array => [self::valueKey($case->value), $i18n->label($case, $group)],
            self::casesForPolicy($policy),
        );

        return $mapped;
    }

    /**
     * 统一遍历 case 构建结果；回调返回 [键, 值]，键为 null 时按列表追加。
     *
     * @template T
     *
     * @param callable(\BackedEnum): array{0: int|string|null, 1: T} $callback
     * @param list<\BackedEnum>|null                                $cases
     *
     * @return array<int|string, T>
     */
    private static function mapCases(callable $callback, ?array $cases = null): array
    {
        if ($cases === null) {
            $cases = EnumIndex::forClass(static::class)->cases;
        }

        $result = [];

        foreach ($cases as $case) {
            [$key, $value] = $callback($case);

            if ($key === null) {
                $result[] = $value;
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    private static function normalizeGroup(string $group): string
    {
        return strcasecmp($group, EnhancedEnum::DEFAULT_GROUP) === 0 ? static::defaultGroup() : $group;
    }

    /**
     * @return list<\BackedEnum>
     */
    private static function casesForPolicy(DuplicatePolicy $policy): array
    {
        if ($policy === DuplicatePolicy::THROW) {
            self::assertUniqueValues();
        }

        return $policy === DuplicatePolicy::SKIP
            ? self::uniqueCases()
            : EnumIndex::forClass(static::class)->cases;
    }

    /**
     * 返回全部 case 中值唯一的部分，歧义值被跳过。
     *
     * @return list<\BackedEnum>
     */
    private static function uniqueCases(): array
    {
        $index = EnumIndex::forClass(static::class);
        $result = [];

        /** @var list<\BackedEnum> $cases */
        $cases = $index->cases;
        foreach ($cases as $case) {
            if (!$index->hasDuplicateValue($case->value)) {
                $result[] = $case;
            }
        }

        return $result;
    }

    private static function assertSupported(): void
    {
        EnumIndex::assertBackedEnum(static::class);
    }
}
