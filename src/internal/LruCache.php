<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

/**
 * 关联数组的 LRU 操作。
 *
 * 缓存存储仍由持有方管理，本类只封装「命中提升到队尾、超限时淘汰队首」
 * 的通用规则，避免 EnumI18n 内两处重复实现且行为漂移。
 *
 * @internal
 */
final class LruCache
{
    /**
     * 读取命中时把条目移到队尾，返回未命中时由调用方决定如何写入。
     *
     * @template T
     * @param array<string, T> $cache
     * @return T|null
     */
    public static function get(array &$cache, string $key): mixed
    {
        if (!array_key_exists($key, $cache)) {
            return null;
        }

        $value = $cache[$key];
        unset($cache[$key]);
        $cache[$key] = $value;

        return $value;
    }

    /**
     * 写入前淘汰最久未使用的条目，保持条目数不超过上限。
     *
     * @param array<array-key, mixed> $cache
     */
    public static function put(array &$cache, string $key, mixed $value, int $maxEntries): void
    {
        if (!array_key_exists($key, $cache) && count($cache) >= $maxEntries) {
            unset($cache[array_key_first($cache)]);
        }
        unset($cache[$key]);
        $cache[$key] = $value;
    }

    /** @param array<array-key, mixed> $cache */
    public static function clear(array &$cache): void
    {
        $cache = [];
    }
}
