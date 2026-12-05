<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\exception;

/**
 * 枚举存在重复 backing value，无法按值唯一确定 case。
 *
 * 继承 \ValueError，与 resolve()/fromValue() 的其它非法值异常共用同一基类，
 * 调用方可用 catch (\ValueError) 统一捕获。
 */
final class DuplicateValueException extends \ValueError implements ThinkEnumsException
{
    private function __construct(string $message)
    {
        parent::__construct($message);
    }

    /**
     * 为按值查找命中歧义创建异常。
     *
     * @param class-string $enumClass 枚举类名
     * @param int|string   $value     重复的 backing value
     * @param string       $details   需要附加的诊断信息，为空时不追加
     */
    public static function forValue(string $enumClass, int|string $value, string $details = ''): self
    {
        $message = sprintf(
            'Enum "%s" has duplicate backing value %s; use a case name instead',
            $enumClass,
            $value
        );

        return new self($details === '' ? $message : $message . '; ' . $details);
    }

    /**
     * @param array<string, int|string>    $duplicates 内部值键到原始值的映射
     * @param array<string, list<string>> $names      内部值键到重复 case 名的映射
     */
    public static function forEnum(string $enumClass, array $duplicates, array $names = []): self
    {
        if ($names === []) {
            $values = array_map(
                static fn (int|string $value): string => is_string($value) ? "'$value'" : (string) $value,
                array_values($duplicates)
            );

            return new self(sprintf(
                'Enum "%s" has duplicate backing values (%s)',
                $enumClass,
                implode(', ', $values)
            ));
        }

        $details = [];
        foreach ($duplicates as $key => $value) {
            $formatted = is_string($value) ? "'$value'" : (string) $value;
            $caseNames = $names[$key] ?? [];
            $details[] = $caseNames === []
                ? $formatted
                : $formatted . ' (' . implode(', ', $caseNames) . ')';
        }

        return new self(sprintf(
            'Enum "%s" has duplicate backing values: %s',
            $enumClass,
            implode(', ', $details)
        ));
    }
}
