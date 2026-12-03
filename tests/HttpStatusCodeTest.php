<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\EnumI18n;
use Initearth\ThinkEnums\HttpStatusCode;
use PHPUnit\Framework\TestCase;
use think\Container;

final class HttpStatusCodeTest extends TestCase
{
    public function testStatusCodesAreUniqueAndResolvable(): void
    {
        HttpStatusCode::assertUniqueValues();

        self::assertNotEmpty(HttpStatusCode::values());
        self::assertTrue(HttpStatusCode::hasValue(404));
        self::assertSame(HttpStatusCode::HTTP_NOT_FOUND, HttpStatusCode::fromValue(404));
    }

    public function testDefaultMessagesCoverAllCases(): void
    {
        $messages = HttpStatusCode::defaultMessages();

        self::assertCount(count(HttpStatusCode::cases()), $messages);
        foreach (HttpStatusCode::cases() as $case) {
            self::assertArrayHasKey($case->name, $messages);
        }
    }

    public function testLabelFallsBackToDefaultMessage(): void
    {
        /** @var \think\Lang $lang */
        $lang = Container::getInstance()->make('lang');
        $i18n = new EnumI18n($lang, dirname(__DIR__) . '/tests/lang');

        self::assertSame('未找到', HttpStatusCode::HTTP_NOT_FOUND->label($i18n));
    }
}
