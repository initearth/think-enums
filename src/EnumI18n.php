<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums;

use think\Lang;

/**
 * 枚举多语言核心：按当前语言集懒加载语言文件，提供描述渲染与实例级缓存。
 *
 * 语言文件位于 <langPath>/<langset>/<group>.php，结构为：
 * [
 *     'UserType' => ['ADMINISTRATOR' => '管理员'],
 * ]
 */
final class EnumI18n
{
    private const int MAX_ENTRIES = 256;

    /** @var array<string, array<string, array<string, array<string, string>>>> langset => group => 类名 => case => 文案 */
    private array $messages = [];

    /** @var array<string, string> 指纹 => 文案 */
    private array $cache = [];

    public function __construct(
        private readonly Lang $lang,
        private readonly string $langPath,
    ) {
    }

    public function label(\BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): string
    {
        $langset = $this->lang->getLangSet();
        $groupKey = strtolower($group);
        $fingerprint = $langset . '|' . $groupKey . '|' . $case::class . '|' . $case->name;

        if (isset($this->cache[$fingerprint])) {
            return $this->cache[$fingerprint];
        }

        $label = $this->translate($langset, $groupKey, $case)
            ?? $this->fallback($case, $group)
            ?? ucwords(strtolower(str_replace('_', ' ', $case->name)));

        if (count($this->cache) >= self::MAX_ENTRIES) {
            array_shift($this->cache);
        }

        return $this->cache[$fingerprint] = $label;
    }

    /**
     * 清空实例内的语言文件快照与描述缓存。
     */
    public function clear(): void
    {
        $this->messages = [];
        $this->cache = [];
    }

    private function translate(string $langset, string $group, \BackedEnum $case): ?string
    {
        if (!isset($this->messages[$langset][$group])) {
            $this->messages[$langset][$group] = $this->load($langset, $group);
        }

        $position = strrpos($case::class, '\\');
        $short = $position === false ? $case::class : substr($case::class, $position + 1);

        return $this->messages[$langset][$group][strtolower($short)][strtolower($case->name)] ?? null;
    }

    /**
     * @return array<string, array<string, string>> 小写类名 => 小写 case 名 => 文案
     */
    private function load(string $langset, string $group): array
    {
        $file = $this->langPath . DIRECTORY_SEPARATOR . $langset . DIRECTORY_SEPARATOR . $group . '.php';
        $data = is_file($file) ? require $file : [];
        if (!is_array($data)) {
            return [];
        }

        $table = [];
        foreach ($data as $class => $cases) {
            if (!is_array($cases)) {
                continue;
            }

            $classKey = strtolower((string) $class);
            foreach ($cases as $name => $text) {
                if (is_string($text) && $text !== '') {
                    $table[$classKey][strtolower((string) $name)] = $text;
                }
            }
        }

        return $table;
    }

    private function fallback(\BackedEnum $case, string $group): ?string
    {
        if (!method_exists($case, 'defaultMessages')) {
            return null;
        }

        $value = $case::defaultMessages($group)[$case->name] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
