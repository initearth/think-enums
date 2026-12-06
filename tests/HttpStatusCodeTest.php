<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\enums\HttpStatusCode;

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
        self::assertSame('Unavailable For Legal Reasons', HttpStatusCode::UNAVAILABLE_FOR_LEGAL_REASONS->label($this->i18n()));
    }

    public function testLabelUsesBuiltInDefaultMessages(): void
    {
        $i18n = $this->i18n();

        self::assertSame('操作成功', HttpStatusCode::OK->label($i18n));
        self::assertSame('请求的资源不存在', HttpStatusCode::NOT_FOUND->label($i18n));
        self::assertSame('验证失败', HttpStatusCode::UNPROCESSABLE_ENTITY->label($i18n));
    }

    public function testDefaultMessagesCoverKnownCaseNames(): void
    {
        $messages = HttpStatusCode::defaultMessages();
        $names    = array_map(static fn (HttpStatusCode $case): string => $case->name, HttpStatusCode::cases());

        self::assertNotSame([], $messages);
        self::assertSame([], array_values(array_diff(array_keys($messages), $names)));
    }

    public function testDefaultMessagesAreEmptyForOtherGroups(): void
    {
        self::assertSame([], HttpStatusCode::defaultMessages('custom'));
    }
}
