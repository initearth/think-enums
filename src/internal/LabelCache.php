<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

/**
 * 文案解析结果的读取缓存；null 表示「未配置文案」，同样是有效缓存条目。
 *
 * @internal
 */
final class LabelCache
{
    /** @var array<string, string|null> */
    private array $items = [];

    public function __construct(private readonly int $maxEntries)
    {
    }

    /**
     * @param \Closure(): ?string $resolver
     */
    public function get(string $key, \Closure $resolver): ?string
    {
        if (array_key_exists($key, $this->items)) {
            $label = $this->items[$key];
            unset($this->items[$key]);
            $this->items[$key] = $label;

            return $label;
        }

        $label = $resolver();
        LruCache::put($this->items, $key, $label, $this->maxEntries);

        return $label;
    }

    public function clear(): void
    {
        LruCache::clear($this->items);
    }
}
