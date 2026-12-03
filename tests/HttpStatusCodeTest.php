<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\enums\HttpStatusCode;
use PHPUnit\Framework\TestCase;
use think\Container;

final class HttpStatusCodeTest extends TestCase
{
    public function testStatusCodesAreUniqueAndResolvable(): void
    {
        HttpStatusCode::assertUniqueValues();

        self::assertNotEmpty(HttpStatusCode::values());
        self::assertTrue(HttpStatusCode::hasValue(404));
        self::assertSame(HttpStatusCode::NOT_FOUND, HttpStatusCode::fromValue(404));
    }

    public function testStatusClassHelpers(): void
    {
        self::assertSame(1, HttpStatusCode::CONTINUE->statusClass());
        self::assertSame(2, HttpStatusCode::OK->statusClass());
        self::assertSame(3, HttpStatusCode::FOUND->statusClass());
        self::assertSame(4, HttpStatusCode::NOT_FOUND->statusClass());
        self::assertSame(5, HttpStatusCode::INTERNAL_SERVER_ERROR->statusClass());

        self::assertTrue(HttpStatusCode::OK->isSuccess());
        self::assertTrue(HttpStatusCode::FOUND->isRedirect());
        self::assertTrue(HttpStatusCode::NOT_FOUND->isClientError());
        self::assertTrue(HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError());

        self::assertFalse(HttpStatusCode::OK->isRedirect());
        self::assertFalse(HttpStatusCode::NOT_FOUND->isServerError());
    }

    public function testLabelFallsBackToFormattedCaseName(): void
    {
        /** @var \think\Lang $lang */
        $lang = Container::getInstance()->make('lang');
        $i18n = new EnumI18n($lang, dirname(__DIR__) . '/tests/lang');

        self::assertSame('Not Found', HttpStatusCode::NOT_FOUND->label($i18n));
    }
}
