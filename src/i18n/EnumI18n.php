<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\i18n;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\exception\MissingLabelException;
use Initearth\ThinkEnums\internal\DiagnosticSink;
use Initearth\ThinkEnums\internal\LabelCache;
use Initearth\ThinkEnums\internal\LabelResolver;
use Initearth\ThinkEnums\internal\SnapshotStore;
use Initearth\ThinkEnums\internal\TranslationSource;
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
 * 本类只做编排：TranslationSource 提供原始语言数据，SnapshotStore 缓存归一化快照，
 * LabelCache 缓存解析结果，LabelResolver 执行解析，DiagnosticSink 统一诊断出口。
 * 子类可覆盖 load() 接入其它翻译源。
 */
class EnumI18n
{
    private const int DEFAULT_MAX_ENTRIES = 256;

    private const int DEFAULT_MAX_SNAPSHOTS = 32;

    private const string MODE_FALLBACK = 'fallback';

    private const string MODE_STRICT = 'strict';

    private readonly TranslationSource $source;

    private readonly SnapshotStore $snapshots;

    private readonly LabelCache $labels;

    private readonly DiagnosticSink $diagnostics;

    private readonly LabelResolver $resolver;

    public function __construct(
        private readonly Lang $lang,
        string $langPath,
        int $maxEntries = self::DEFAULT_MAX_ENTRIES,
        int $maxSnapshots = self::DEFAULT_MAX_SNAPSHOTS,
        private readonly string $missingLabelMode = self::MODE_FALLBACK,
    ) {
        if ($maxEntries < 1 || $maxSnapshots < 1) {
            throw new \InvalidArgumentException('EnumI18n cache limits must be positive integers');
        }
        if (!in_array($missingLabelMode, [self::MODE_FALLBACK, self::MODE_STRICT], true)) {
            throw new \InvalidArgumentException(sprintf('Invalid missing label mode "%s"', $missingLabelMode));
        }

        $this->diagnostics = new DiagnosticSink();
        $this->source = new TranslationSource($langPath, $this->diagnostics);
        $this->snapshots = new SnapshotStore($maxSnapshots);
        $this->labels = new LabelCache($maxEntries);
        $this->resolver = new LabelResolver($this->diagnostics);
    }

    /**
     * 注册非法翻译条目诊断；$throwOnInvalid 为 true 时同时抛出 InvalidTranslationEntryException。
     */
    public function setInvalidEntryListener(?\Closure $listener, bool $throwOnInvalid = false): void
    {
        $this->diagnostics->setListener($listener, $throwOnInvalid);
    }

    public function label(\BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): string
    {
        $label = $this->resolveLabel($case, $group);
        if ($label !== null) {
            return $label;
        }

        if ($this->missingLabelMode === self::MODE_STRICT) {
            throw new MissingLabelException(sprintf(
                'Missing label for %s::%s in group "%s"',
                $case::class,
                $case->name,
                strtolower($this->resolver->normalizeGroup($case, $group)),
            ));
        }

        return self::formatCaseName($case->name);
    }

    /**
     * 权威文案入口：仅在语言包或枚举内置文案命中时返回文案，纯 case 名回退返回 null。
     *
     * 自身持有可缓存 null 的结果缓存，同时作为 think-response 的 EnumLabeler 契约实现，
     * 下游无需再自建缓存或按语言集重置。
     */
    public function tryLabel(\BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): ?string
    {
        return $this->resolveLabel($case, $group);
    }

    /**
     * 当前语言集。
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
        $this->snapshots->clear();
        $this->labels->clear();
    }

    /**
     * case 名到可读名的统一格式化算法。
     */
    private static function formatCaseName(string $name): string
    {
        return mb_convert_case(str_replace('_', ' ', $name), MB_CASE_TITLE, 'UTF-8');
    }

    /**
     * 按「语言包 → 枚举内置文案」顺序解析文案；两者均未命中时返回 null。
     */
    private function resolveLabel(\BackedEnum $case, string $group): ?string
    {
        $group       = $this->resolver->normalizeGroup($case, $group);
        $langset     = $this->lang->getLangSet();
        $groupKey    = strtolower($group);
        $fingerprint = $langset . '|' . $groupKey . '|' . $case::class . '|' . $case->name;

        return $this->labels->get(
            $fingerprint,
            fn (): ?string => $this->resolve($langset, $groupKey, $case),
        );
    }

    private function resolve(string $langset, string $group, \BackedEnum $case): ?string
    {
        return $this->resolver->translate($this->snapshot($langset, $group), $case)
            ?? $this->resolver->fallback($case, $group, $langset);
    }

    /**
     * @return array<string, array<string, string>> 小写完整类名或短类名 => 小写 case 名 => 文案
     */
    private function snapshot(string $langset, string $group): array
    {
        return $this->snapshots->get(
            $langset . '|' . $group,
            fn (): array => $this->resolver->normalizeMessages($this->load($langset, $group), $langset, $group),
        );
    }

    /**
     * @return array<array-key, mixed> 原始结构：类名或短类名 => [case 名 => 文案]
     */
    protected function load(string $langset, string $group): array
    {
        return $this->source->load($langset, $group);
    }
}
