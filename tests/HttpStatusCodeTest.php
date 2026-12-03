<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\HttpStatusCode;
use PHPUnit\Framework\TestCase;

final class HttpStatusCodeTest extends TestCase
{
    public function testStatusCodesAreUniqueAndResolvable(): void
    {
        HttpStatusCode::assertUniqueValues();

        self::assertNotEmpty(HttpStatusCode::values());
        self::assertTrue(HttpStatusCode::hasValue(404));
        self::assertSame(HttpStatusCode::HTTP_NOT_FOUND, HttpStatusCode::fromValue(404));
    }
}
