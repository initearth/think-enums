<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

use Initearth\ThinkEnums\contract\EnhancedEnum;

/**
 * 文案解析的纯逻辑：从语言包快照与枚举内置文案中解析，不缓存、不诊断策略和严格模式。
 *
 * @internal
 */
final class LabelResolver
{
    public function __construct(private readonly DiagnosticSink $diagnostics)
    {
    }

    /**
     * 归一化枚举分组：default_group 哨兵值由枚举自身的 defaultGroup() 决定。
     */
    public function normalizeGroup(\BackedEnum $case, string $group): string
    {
        if (strcasecmp($group, EnhancedEnum::DEFAULT_GROUP) !== 0) {
            return $group;
        }

        if (!method_exists($case, 'defaultGroup')) {
            return EnhancedEnum::DEFAULT_GROUP;
        }

        $resolved = call_user_func([$case, 'defaultGroup']);

        return is_string($resolved) && $resolved !== '' ? $resolved : EnhancedEnum::DEFAULT_GROUP;
    }

    /**
     * @param array<string, array<string, string>> $messages
     */
    public function translate(array $messages, \BackedEnum $case): ?string
    {
        $class = strtolower(ltrim($case::class, '\\'));
        $name  = strtolower($case->name);

        if (isset($messages[$class][$name])) {
            return $messages[$class][$name];
        }

        $position = strrpos($class, '\\');
        $short = $position === false ? $class : substr($class, $position + 1);

        return $messages[$short][$name] ?? null;
    }

    /**
     * 按「枚举内置文案」回退；未配置时返回 null。
     */
    public function fallback(\BackedEnum $case, string $group, string $langset): ?string
    {
        if (!method_exists($case, 'defaultMessages')) {
            return null;
        }

        $messages = call_user_func([$case, 'defaultMessages'], $group);
        if (!is_array($messages)) {
            $this->diagnostics->report([
                'langset' => $langset,
                'group'   => $group,
                'class'   => $case::class,
                'case'    => $case->name,
                'reason'  => 'defaultMessages() 返回值不是数组',
            ]);

            return null;
        }

        $value = self::findDefaultMessage($messages, $case->name);
        if ($value !== null && (!is_string($value) || $value === '')) {
            $this->diagnostics->report([
                'langset' => $langset,
                'group'   => $group,
                'class'   => $case::class,
                'case'    => $case->name,
                'reason'  => '内置文案不是非空字符串',
            ]);

            return null;
        }

        return is_string($value) ? $value : null;
    }

    /**
     * @param array<array-key, mixed> $messages
     * @return array<string, array<string, string>>
     */
    public function normalizeMessages(array $messages, string $langset, string $group): array
    {
        $table = [];
        foreach ($messages as $class => $cases) {
            if (!is_array($cases)) {
                $this->diagnostics->report([
                    'langset' => $langset,
                    'group'   => $group,
                    'class'   => (string) $class,
                    'case'    => null,
                    'reason'  => '类条目不是数组',
                ]);

                continue;
            }

            $classKey = strtolower(ltrim((string) $class, '\\'));
            foreach ($cases as $name => $text) {
                if (!is_string($text) || $text === '') {
                    $this->diagnostics->report([
                        'langset' => $langset,
                        'group'   => $group,
                        'class'   => (string) $class,
                        'case'    => (string) $name,
                        'reason'  => '文案不是非空字符串',
                    ]);

                    continue;
                }

                $table[$classKey][strtolower((string) $name)] = $text;
            }
        }

        return $table;
    }

    /** @param array<array-key, mixed> $messages */
    private static function findDefaultMessage(array $messages, string $name): mixed
    {
        if (array_key_exists($name, $messages)) {
            return $messages[$name];
        }

        $needle = strtolower($name);
        foreach ($messages as $key => $value) {
            if (is_string($key) && strtolower($key) === $needle) {
                return $value;
            }
        }

        return null;
    }
}
