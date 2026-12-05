<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

use Initearth\ThinkEnums\contract\EnhancedEnum;

/**
 * 枚举索引：按枚举类缓存不可变元数据。缓存内容与请求上下文无关。
 *
 * @internal
 */
final class EnumIndex
{
    /** @var array<class-string, self> */
    private static array $cache = [];

    /** @var array<class-string, string> */
    private static array $defaultGroups = [];

    /**
     * @param class-string $class
     */
    public static function defaultGroup(string $class): string
    {
        return self::$defaultGroups[$class] ??= (static function () use ($class): string {
            $reflection = new \ReflectionClass($class);

            return $reflection->hasConstant('DEFAULT_GROUP')
                ? (string) $reflection->getConstant('DEFAULT_GROUP')
                : EnhancedEnum::DEFAULT_GROUP;
        })();
    }

    /** @var list<\BackedEnum> */
    public private(set) array $cases;

    /** @var list<\BackedEnum> 值唯一的 case，歧义值被跳过 */
    public private(set) array $uniqueCases;

    /** @var list<string> */
    public private(set) array $names;

    /** @var list<int|string> */
    public private(set) array $values;

    /** @var array<string, \BackedEnum> */
    public private(set) array $byName;

    /** @var array<string, \BackedEnum> */
    public private(set) array $byValue;

    /** @var array<string, int|string> */
    public private(set) array $duplicateValues;

    /** @var array<string, list<string>> */
    public private(set) array $duplicateCaseNames;

    public bool $hasDuplicates {
        get => $this->duplicateValues !== [];
    }

    /**
     * @param list<\BackedEnum> $cases
     */
    private function __construct(array $cases)
    {
        $names = [];
        $values = [];
        $byName = [];
        $byValue = [];
        $duplicateValues = [];
        $duplicateCaseNames = [];

        foreach ($cases as $case) {
            $names[] = $case->name;
            $values[] = $case->value;
            $byName[$case->name] = $case;

            $key = self::valueKey($case->value);
            if (array_key_exists($key, $byValue)) {
                if (!isset($duplicateValues[$key])) {
                    $duplicateValues[$key] = $case->value;
                    $duplicateCaseNames[$key] = [$byValue[$key]->name];
                }
                $duplicateCaseNames[$key][] = $case->name;
            } else {
                $byValue[$key] = $case;
            }
        }

        $uniqueCases = [];
        foreach ($cases as $case) {
            if (!isset($duplicateValues[self::valueKey($case->value)])) {
                $uniqueCases[] = $case;
            }
        }

        $this->cases = $cases;
        $this->uniqueCases = $uniqueCases;
        $this->names = $names;
        $this->values = $values;
        $this->byName = $byName;
        $this->byValue = $byValue;
        $this->duplicateValues = $duplicateValues;
        $this->duplicateCaseNames = $duplicateCaseNames;
    }

    /**
     * 用 i:/s: 前缀区分整数与字符串 backing value，避免 PHP 数组键转型。
     */
    public static function valueKey(int|string $value): string
    {
        return (is_int($value) ? 'i:' : 's:') . $value;
    }

    /**
     * @param class-string $class
     */
    public static function forClass(string $class): self
    {
        return self::$cache[$class] ??= self::build($class);
    }

    /**
     * @param class-string $class
     */
    public static function clear(string $class): void
    {
        unset(self::$cache[$class], self::$defaultGroups[$class]);
    }

    public static function clearAll(): void
    {
        self::$cache = [];
        self::$defaultGroups = [];
    }

    /**
     * @param class-string $class
     */
    public static function assertBackedEnum(string $class): void
    {
        if (!is_subclass_of($class, \BackedEnum::class)) {
            throw new \LogicException(sprintf('"%s" must be a backed enum to use EnumEnhance', $class));
        }
    }

    public function caseByName(string $name): ?\BackedEnum
    {
        return $this->byName[$name] ?? null;
    }

    /**
     * 重复值无法唯一确定 case，返回 null。
     */
    public function caseByValue(int|string $value): ?\BackedEnum
    {
        if ($this->hasDuplicateValue($value)) {
            return null;
        }

        return $this->byValue[self::valueKey($value)] ?? null;
    }

    public function hasDuplicateValue(int|string $value): bool
    {
        return isset($this->duplicateValues[self::valueKey($value)]);
    }

    /**
     * @param class-string $class
     */
    private static function build(string $class): self
    {
        self::assertBackedEnum($class);

        /** @var list<\BackedEnum> $cases */
        $cases = $class::cases();

        return new self($cases);
    }
}
