<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\internal\LruCache;

final class LruCacheTest extends TestCase
{
    public function testGetPromotesHitToTail(): void
    {
        $cache = ['a' => 1, 'b' => 2, 'c' => 3];

        self::assertSame(1, LruCache::get($cache, 'a'));
        self::assertSame(['b', 'c', 'a'], array_keys($cache));
    }

    public function testGetPromotesNullValue(): void
    {
        $cache = ['a' => null, 'b' => 2];

        self::assertNull(LruCache::get($cache, 'a'));
        self::assertSame(['b', 'a'], array_keys($cache));
    }

    public function testGetLeavesCacheUntouchedOnMiss(): void
    {
        $cache = ['a' => 1, 'b' => 2];

        self::assertNull(LruCache::get($cache, 'missing'));
        self::assertSame(['a', 'b'], array_keys($cache));
    }

    public function testPutEvictsOldestEntryAtCapacity(): void
    {
        $cache = [];
        LruCache::put($cache, 'a', 1, 2);
        LruCache::put($cache, 'b', 2, 2);
        LruCache::put($cache, 'c', 3, 2);

        self::assertSame(['b' => 2, 'c' => 3], $cache);
    }

    public function testPutRefreshesExistingKeyWithoutEviction(): void
    {
        $cache = ['a' => 1, 'b' => 2];

        LruCache::put($cache, 'a', 9, 2);

        self::assertSame(['b' => 2, 'a' => 9], $cache);
    }

    public function testClearEmptiesCache(): void
    {
        $cache = ['a' => 1];

        LruCache::clear($cache);

        self::assertSame([], $cache);
    }
}
