<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\EnumI18n;
use Initearth\ThinkEnums\tests\fixtures\DefaultMessageEnum;
use Initearth\ThinkEnums\tests\fixtures\DuplicateValueEnum;
use Initearth\ThinkEnums\tests\fixtures\NoTranslationEnum;
use Initearth\ThinkEnums\tests\fixtures\Other\TestIntEnum as OtherTestIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TestIntEnum;
use PHPUnit\Framework\TestCase;
use think\Container;
use think\Lang;

final class EnumI18nTest extends TestCase
{
    private function lang(): Lang
    {
        /** @var Lang $lang */
        $lang = Container::getInstance()->make('lang');

        return $lang;
    }

    private function i18n(): EnumI18n
    {
        return new EnumI18n($this->lang(), __DIR__ . '/lang');
    }

    public function testLoadsLanguageFileForCurrentLangSet(): void
    {
        self::assertSame('管理员', $this->i18n()->label(TestIntEnum::ADMIN));
        self::assertSame('主持人', $this->i18n()->label(TestIntEnum::MODERATOR));
    }

    public function testFullClassNameWinsOverShortName(): void
    {
        $i18n = $this->i18n();

        self::assertSame('其他管理员', $i18n->label(OtherTestIntEnum::ADMIN));
        self::assertSame('管理员', $i18n->label(TestIntEnum::ADMIN));
    }

    public function testLanguageSwitchLoadsAnotherLangSet(): void
    {
        $lang = $this->lang();
        $i18n = $this->i18n();

        try {
            $lang->setLangSet('zh-cn');
            self::assertSame('管理员', $i18n->label(TestIntEnum::ADMIN));

            $lang->setLangSet('en');
            self::assertSame('Administrator', $i18n->label(TestIntEnum::ADMIN));
        } finally {
            $lang->setLangSet('zh-cn');
        }
    }

    public function testGroupUsesSeparateFile(): void
    {
        self::assertSame('自定义管理员', $this->i18n()->label(TestIntEnum::ADMIN, 'custom'));
    }

    public function testFallsBackToDefaultMessages(): void
    {
        self::assertSame('就绪', $this->i18n()->label(DefaultMessageEnum::READY));
    }

    public function testGroupIsNormalizedForDefaultMessages(): void
    {
        $i18n = $this->i18n();

        self::assertSame('custom', $i18n->label(DefaultMessageEnum::GROUP, 'CUSTOM'));
        self::assertSame('custom', $i18n->label(DefaultMessageEnum::GROUP, 'custom'));
    }

    public function testRejectsUnsafeGroupPath(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->i18n()->label(TestIntEnum::ADMIN, '../config');
    }

    public function testRejectsUnsafeLangSetPath(): void
    {
        $lang = $this->lang();
        $this->expectException(\InvalidArgumentException::class);

        try {
            $lang->setLangSet('../secret');
            $this->i18n()->label(TestIntEnum::ADMIN);
        } finally {
            $lang->setLangSet('zh-cn');
        }
    }

    public function testLoadCanBeOverriddenBySubclass(): void
    {
        $i18n = new class ($this->lang(), __DIR__ . '/lang') extends EnumI18n {
            protected function load(string $langset, string $group): array
            {
                return ['testintenum' => ['admin' => '自定义来源']];
            }
        };

        self::assertSame('自定义来源', $i18n->label(TestIntEnum::ADMIN));
    }

    public function testLanguageFileWinsOverDefaultMessages(): void
    {
        $case = DuplicateValueEnum::fromName('SECOND');
        self::assertSame('语言包第二', $this->i18n()->label($case));
    }

    public function testFallsBackToFormattedCaseName(): void
    {
        self::assertSame('Http Not Found', $this->i18n()->label(NoTranslationEnum::HTTP_NOT_FOUND));
    }

    public function testClearResetsCache(): void
    {
        $i18n = $this->i18n();
        self::assertSame('管理员', $i18n->label(TestIntEnum::ADMIN));

        $i18n->clear();

        self::assertSame('管理员', $i18n->label(TestIntEnum::ADMIN));
    }

    public function testClearResetsLanguageFileSnapshot(): void
    {
        $i18n = $this->i18n();
        $i18n->label(TestIntEnum::ADMIN);

        $reflection = new \ReflectionProperty(EnumI18n::class, 'messages');
        self::assertNotSame([], $reflection->getValue($i18n));

        $i18n->clear();

        self::assertSame([], $reflection->getValue($i18n));
    }

    public function testNonArrayLanguageFileIsIgnored(): void
    {
        self::assertSame('Admin', $this->i18n()->label(TestIntEnum::ADMIN, 'invalid'));
    }

    public function testCacheEvictsOldestEntryAtCapacity(): void
    {
        $i18n = $this->i18n();
        $i18n->label(TestIntEnum::ADMIN);

        $reflection = new \ReflectionProperty(EnumI18n::class, 'cache');
        $reflection->setValue($i18n, array_fill(0, 256, '占用'));

        $i18n->label(TestIntEnum::ADMIN);

        self::assertCount(256, $reflection->getValue($i18n));
    }
}
