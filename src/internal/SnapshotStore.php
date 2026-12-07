<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

/**
 * 归一化语言快照的读取缓存。
 *
 * @internal
 */
final class SnapshotStore
{
    /** @var array<string, array<string, array<string, string>>> */
    private array $items = [];

    public function __construct(private readonly int $maxEntries)
    {
    }

    /**
     * @param \Closure(): array<string, array<string, string>> $loader
     * @return array<string, array<string, string>>
     */
    public function get(string $key, \Closure $loader): array
    {
        $snapshots = LruCache::get($this->items, $key);
        if ($snapshots !== null) {
            return $snapshots;
        }

        $snapshots = $loader();
        LruCache::put($this->items, $key, $snapshots, $this->maxEntries);

        return $snapshots;
    }

    public function clear(): void
    {
        LruCache::clear($this->items);
    }
}
