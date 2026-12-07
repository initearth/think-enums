<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\i18n;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\exception\InvalidTranslationEntryException;
use Initearth\ThinkEnums\exception\MissingLabelException;
use think\Lang;

/**
 * 枚举多语言核心：按当前语言集懒加载语言文件，提供描述渲染与实例级缓存。
 *
 * 语言文件位于 <langPath>/<langset>/<group>.php，结构为：
 * [
 *     'App\UserType' => ['ADMINISTRATOR' => '管理员'],
 *     'UserType'     => ['ADMINISTRATOR' => '短类名兜底'],
 * ]
 *
 * 完整类名优先，短类名兜底；两者均大小写不敏感。
 *
 * 子类可覆盖 load() 接入其它翻译源，返回结构与语言文件一致；归一化与合法性过滤由 EnumI18n 统一处理。
 */
class EnumI18n
{
    private const int DEFAULT_MAX_ENTRIES = 256;

    private const int DEFAULT_MAX_SNAPSHOTS = 32;

    private const string MODE_FALLBACK = 'fallback';

    private const string MODE_STRICT = 'strict';

    /** @var array<string, array<string, array<string, string>>> 快照键（langset|group）=> 类名 => case => 文案 */
    private array $messages = [];

    /** @var array<string, string> 指纹 => 文案，按访问顺序实现 LRU 淘汰 */
    private array $cache = [];

    /** @var null|\Closure(array{langset: string, group: string, class: string, case: string|null, reason: string}): void */
    private ?\Closure $invalidEntryListener = null;

    private bool $throwOnInvalidEntry = false;

    public function __construct(
        private readonly Lang $lang,
        private readonly string $langPath,
        private readonly int $maxEntries = self::DEFAULT_MAX_ENTRIES,
        private readonly int $maxSnapshots = self::DEFAULT_MAX_SNAPSHOTS,
        private readonly string $missingLabelMode = self::MODE_FALLBACK,
    ) {
        if ($maxEntries < 1 || $maxSnapshots < 1) {
            throw new \InvalidArgumentException('EnumI18n cache limits must be positive integers');
        }
        if (!in_array($missingLabelMode, [self::MODE_FALLBACK, self::MODE_STRICT], true)) {
            throw new \InvalidArgumentException(sprintf('Invalid missing label mode "%s"', $missingLabelMode));
        }
    }

    /**
     * 注册非法翻译条目诊断；$throwOnInvalid 为 true 时同时抛出 InvalidTranslationEntryException。
     */
    public function setInvalidEntryListener(?\Closure $listener, bool $throwOnInvalid = false): void
    {
        $this->invalidEntryListener = $listener;
        $this->throwOnInvalidEntry = $throwOnInvalid;
    }

    public function label(\BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): string
    {
        $group = self::normalizeGroup($case, $group);
        $langset = $this->lang->getLangSet();
        // 分组名大小写不敏感，语言文件与 defaultMessages 统一使用归一化值。
        $groupKey = strtolower($group);
        $fingerprint = $langset . '|' . $groupKey . '|' . $case::class . '|' . $case->name;

        if (isset($this->cache[$fingerprint])) {
            $label = $this->cache[$fingerprint];
            // 命中后移到队尾，使淘汰顺序变为 LRU。
            unset($this->cache[$fingerprint]);

            return $this->cache[$fingerprint] = $label;
        }

        $label = $this->resolve($langset, $groupKey, $case);

        if ($label === null) {
            if ($this->missingLabelMode === self::MODE_STRICT) {
                throw new MissingLabelException(sprintf(
                    'Missing label for %s::%s in group "%s"',
                    $case::class,
                    $case->name,
                    $groupKey,
                ));
            }

            $label = mb_convert_case(str_replace('_', ' ', $case->name), MB_CASE_TITLE, 'UTF-8');
        }

        if (count($this->cache) >= $this->maxEntries) {
            unset($this->cache[array_key_first($this->cache)]);
        }

        return $this->cache[$fingerprint] = $label;
    }

    /**
     * 仅在语言包或枚举内置文案命中时返回文案。
     *
     * 与 label() 的差异：
     * - 纯 case 名回退（无任何文案配置）返回 null，而不是格式化后的 case 名；
     * - 不受 missingLabelMode=strict 影响，永不抛 MissingLabelException。
     *
     * 供下游区分「已配置文案」与「仅靠 case 名回退」，避免通过字符串比较反推文案来源。
     */
    public function tryLabel(\BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): ?string
    {
        $group       = self::normalizeGroup($case, $group);
        $langset     = $this->lang->getLangSet();
        $groupKey    = strtolower($group);
        $fingerprint = $langset . '|' . $groupKey . '|' . $case::class . '|' . $case->name;

        // 刻意不读 $this->cache：缓存中可能存放的是 case 名回退值，
        // 直接复用会把「无文案」误判为「有文案」。
        $label = $this->resolve($langset, $groupKey, $case);

        if ($label === null) {
            return null;
        }

        if (count($this->cache) >= $this->maxEntries) {
            unset($this->cache[array_key_first($this->cache)]);
        }

        return $this->cache[$fingerprint] = $label;
    }

    private static function normalizeGroup(\BackedEnum $case, string $group): string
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
     * 当前语言集。
     *
     * 供下游基于本实例做结果缓存时构造完整缓存键：
     * 语言集是文案解析的关键维度，仅用分组名会让切换语言后命中旧文案。
     */
    public function langset(): string
    {
        return $this->lang->getLangSet();
    }

    /**
     * 清空实例内的语言文件快照与描述缓存。
     */
    public function clear(): void
    {
        $this->messages = [];
        $this->cache = [];
    }

    /**
     * 按「语言包 → 枚举内置文案」顺序解析文案；两者均未命中时返回 null。
     *
     * @return string|null 语言包文案、内置文案；均未命中时为 null
     */
    private function resolve(string $langset, string $group, \BackedEnum $case): ?string
    {
        return $this->translate($langset, $group, $case)
            ?? $this->fallback($case, $group, $langset);
    }

    private function translate(string $langset, string $group, \BackedEnum $case): ?string
    {
        $messages = $this->snapshot($langset, $group);
        $class = strtolower(ltrim($case::class, '\\'));
        $name = strtolower($case->name);

        if (isset($messages[$class][$name])) {
            return $messages[$class][$name];
        }

        $position = strrpos($class, '\\');
        $short = $position === false ? $class : substr($class, $position + 1);

        return $messages[$short][$name] ?? null;
    }

    /**
     * 读取并缓存语言文件快照；按访问顺序做 LRU 淘汰，避免常驻进程无限累积。
     *
     * @return array<string, array<string, string>> 小写完整类名或短类名 => 小写 case 名 => 文案
     */
    private function snapshot(string $langset, string $group): array
    {
        $key = $langset . '|' . $group;

        if (isset($this->messages[$key])) {
            $messages = $this->messages[$key];
            unset($this->messages[$key]);

            return $this->messages[$key] = $messages;
        }

        $messages = $this->normalizeMessages($this->load($langset, $group), $langset, $group);

        if (count($this->messages) >= $this->maxSnapshots) {
            unset($this->messages[array_key_first($this->messages)]);
        }

        return $this->messages[$key] = $messages;
    }

    /**
     * @return array<array-key, mixed> 原始结构：类名或短类名 => [case 名 => 文案]
     */
    protected function load(string $langset, string $group): array
    {
        self::assertPathSegment($langset, 'set');
        self::assertPathSegment($group, 'group');

        $file = $this->langPath . DIRECTORY_SEPARATOR . $langset . DIRECTORY_SEPARATOR . $group . '.php';
        $data = is_file($file) ? require $file : [];
        if (!is_array($data)) {
            $this->reportInvalidEntry($langset, $group, '', null, '语言文件顶层不是数组');

            return [];
        }

        return $data;
    }

    /**
     * @param array<array-key, mixed> $messages
     * @return array<string, array<string, string>> 小写完整类名或短类名 => 小写 case 名 => 文案
     */
    private function normalizeMessages(array $messages, string $langset, string $group): array
    {
        $table = [];
        foreach ($messages as $class => $cases) {
            if (!is_array($cases)) {
                $this->reportInvalidEntry($langset, $group, (string) $class, null, '类条目不是数组');

                continue;
            }

            $classKey = strtolower(ltrim((string) $class, '\\'));
            foreach ($cases as $name => $text) {
                if (!is_string($text) || $text === '') {
                    $this->reportInvalidEntry($langset, $group, (string) $class, (string) $name, '文案不是非空字符串');

                    continue;
                }

                $table[$classKey][strtolower((string) $name)] = $text;
            }
        }

        return $table;
    }

    private function reportInvalidEntry(
        string $langset,
        string $group,
        string $class,
        ?string $case,
        string $reason,
    ): void {
        $entry = [
            'langset' => $langset,
            'group' => $group,
            'class' => $class,
            'case' => $case,
            'reason' => $reason,
        ];
        $this->invalidEntryListener?->__invoke($entry);

        if ($this->throwOnInvalidEntry) {
            $target = $class === '' ? '(root)' : $class . ($case === null ? '' : '::' . $case);
            throw new InvalidTranslationEntryException(sprintf(
                'Invalid translation entry for %s|%s %s: %s',
                $langset,
                $group,
                $target,
                $reason,
            ));
        }
    }

    private static function assertPathSegment(string $value, string $kind): void
    {
        if (preg_match('/\A[A-Za-z0-9_-]+\z/', $value) !== 1) {
            throw new \InvalidArgumentException(sprintf('Invalid enum language %s "%s"', $kind, $value));
        }
    }

    private function fallback(\BackedEnum $case, string $group, string $langset): ?string
    {
        if (!method_exists($case, 'defaultMessages')) {
            return null;
        }

        $messages = call_user_func([$case, 'defaultMessages'], $group);
        if (!is_array($messages)) {
            $this->reportInvalidEntry($langset, $group, $case::class, $case->name, 'defaultMessages() 返回值不是数组');

            return null;
        }

        $value = self::findDefaultMessage($messages, $case->name);
        if ($value !== null && (!is_string($value) || $value === '')) {
            $this->reportInvalidEntry($langset, $group, $case::class, $case->name, '内置文案不是非空字符串');

            return null;
        }

        return is_string($value) ? $value : null;
    }

    /**
     * 按 case 名查找内置文案，规则与语言包一致：精确匹配优先，其次大小写不敏感匹配。
     *
     * @param array<array-key, mixed> $messages
     */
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
