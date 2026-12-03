<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\support\enums\HttpStatusCode;
use Initearth\ThinkEnums\support\internal\EnumIndex;
use Initearth\ThinkEnums\tests\fixtures\NumericStringEnum;
use Initearth\ThinkEnums\tests\fixtures\TestIntEnum;
use PHPUnit\Framework\TestCase;

final class BuiltinEnumTest extends TestCase
{
    public function testAllHttpStatusCodesAreUnique(): void
    {
        HttpStatusCode::assertUniqueValues();

        self::assertNotEmpty(HttpStatusCode::values());
        self::assertTrue(HttpStatusCode::hasValue(404));
        self::assertSame(HttpStatusCode::HTTP_NOT_FOUND, HttpStatusCode::fromValue(404));
    }

    public function testValueKeyIsolatesIntegerAndStringBackingValues(): void
    {
        self::assertSame('i:1', EnumIndex::valueKey(1));
        self::assertSame('s:1', EnumIndex::valueKey('1'));

        self::assertTrue(TestIntEnum::hasValue(1));
        self::assertFalse(TestIntEnum::hasValue('1'));
        self::assertTrue(NumericStringEnum::hasValue('1'));
        self::assertFalse(NumericStringEnum::hasValue(1));
        self::assertSame(NumericStringEnum::ONE, NumericStringEnum::fromValue('1'));
    }
}
