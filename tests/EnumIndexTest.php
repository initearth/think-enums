<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\internal\EnumIndex;
use Initearth\ThinkEnums\tests\fixtures\CustomGroupEnum;
use Initearth\ThinkEnums\tests\fixtures\TestIntEnum;
use PHPUnit\Framework\TestCase;

final class EnumIndexTest extends TestCase
{
    public function testClearRemovesClassMetadataAndDefaultGroup(): void
    {
        self::assertSame('team', EnumIndex::defaultGroup(CustomGroupEnum::class));
        self::assertSame(CustomGroupEnum::OWNER, EnumIndex::forClass(CustomGroupEnum::class)->caseByName('OWNER'));

        EnumIndex::clear(CustomGroupEnum::class);

        self::assertArrayNotHasKey(CustomGroupEnum::class, self::staticProperty('cache'));
        self::assertArrayNotHasKey(CustomGroupEnum::class, self::staticProperty('defaultGroups'));
    }

    public function testClearAllResetsBothCaches(): void
    {
        EnumIndex::defaultGroup(TestIntEnum::class);
        EnumIndex::forClass(TestIntEnum::class);

        EnumIndex::clearAll();

        self::assertSame([], self::staticProperty('cache'));
        self::assertSame([], self::staticProperty('defaultGroups'));
    }

    /**
     * @return array<string, mixed>
     */
    private static function staticProperty(string $name): array
    {
        $value = (new \ReflectionProperty(EnumIndex::class, $name))->getValue();
        self::assertIsArray($value);

        return $value;
    }
}
