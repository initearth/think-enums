<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\exception\InvalidTranslationEntryException;
use Initearth\ThinkEnums\exception\MissingLabelException;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\internal\LabelCache;
use Initearth\ThinkEnums\internal\SnapshotStore;
use Initearth\ThinkEnums\tests\fixtures\CustomGroupEnum;
use Initearth\ThinkEnums\tests\fixtures\DefaultMessageEnum;
use Initearth\ThinkEnums\tests\fixtures\DuplicateValueEnum;
use Initearth\ThinkEnums\tests\fixtures\EmptyGroupEnum;
use Initearth\ThinkEnums\tests\fixtures\InvalidDefaultMessageEnum;
use Initearth\ThinkEnums\tests\fixtures\NonArrayDefaultMessageEnum;
use Initearth\ThinkEnums\tests\fixtures\NoTranslationEnum;
use Initearth\ThinkEnums\tests\fixtures\Other\TestIntEnum as OtherTestIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TestIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TitleCaseMessageEnum;
use Initearth\ThinkEnums\tests\fixtures\UnicodeNameEnum;

final class EnumI18nTest extends TestCase
{
    public function testLoadsLanguageFileForCurrentLangSet(): void
    {
        self::assertSame('管理员', $this->i18n()->label(TestIntEnum::ADMIN));
        self::assertSame('主持人', $this->i18n()->label(TestIntEnum::MODERATOR));
    }

    public function testKeysAreCaseInsensitive(): void
    {
        self::assertSame('大小写不敏感', $this->i18n()->label(TestIntEnum::ADMIN, 'case'));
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
            self::assertSame('zh-cn', $i18n->langset());
            self::assertSame('管理员', $i18n->label(TestIntEnum::ADMIN));

            $lang->setLangSet('en');
            self::assertSame('en', $i18n->langset());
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

    public function testDefaultGroupIsCaseInsensitive(): void
    {
        $i18n = $this->i18n();

        self::assertSame('团队负责人', $i18n->label(CustomGroupEnum::OWNER, 'enums'));
        self::assertSame('团队负责人', $i18n->label(CustomGroupEnum::OWNER, 'ENUMS'));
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
                return [TestIntEnum::class => ['ADMIN' => '自定义来源']];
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

        self::assertNotSame([], $this->snapshotItems($i18n));

        $i18n->clear();

        self::assertSame([], $this->snapshotItems($i18n));
    }

    public function testNonArrayLanguageFileIsIgnored(): void
    {
        self::assertSame('Admin', $this->i18n()->label(TestIntEnum::ADMIN, 'invalid'));
    }

    public function testCacheEvictsOldestEntryAtCapacity(): void
    {
        $i18n = $this->i18n();
        $i18n->label(TestIntEnum::ADMIN);

        $entries = [];
        for ($i = 0; $i < 256; $i++) {
            $entries['filler-' . $i] = '占用';
        }
        $this->setLabelItems($i18n, $entries);

        $i18n->label(TestIntEnum::ADMIN);

        self::assertCount(256, $this->labelItems($i18n));
    }

    public function testCacheEvictsLeastRecentlyUsedEntry(): void
    {
        $i18n = $this->i18n();
        $fingerprint = $this->lang()->getLangSet() . '|enums|' . TestIntEnum::class . '|ADMIN';

        $entries = [$fingerprint => '旧的'];
        for ($i = 0; $i < 255; $i++) {
            $entries['filler-' . $i] = '填充';
        }

        $this->setLabelItems($i18n, $entries);

        // 命中一次，$fingerprint 被提升为最近使用。
        self::assertSame('旧的', $i18n->label(TestIntEnum::ADMIN));

        // 新增条目触发淘汰，应淘汰最久未使用的 filler-0。
        $i18n->label(TestIntEnum::MODERATOR);

        $cache = $this->labelItems($i18n);
        self::assertArrayHasKey($fingerprint, $cache);
        self::assertArrayNotHasKey('filler-0', $cache);
        self::assertCount(256, $cache);
    }

    public function testLanguageFileSnapshotsAreBounded(): void
    {
        $lang = $this->lang();
        $i18n = $this->i18n();
        $max = (new \ReflectionClassConstant(EnumI18n::class, 'DEFAULT_MAX_SNAPSHOTS'))->getValue();

        try {
            for ($i = 0; $i < $max + 8; $i++) {
                $lang->setLangSet('lang' . $i);
                $i18n->label(TestIntEnum::ADMIN);
            }
        } finally {
            $lang->setLangSet('zh-cn');
        }

        self::assertCount($max, $this->snapshotItems($i18n));
    }

    public function testLanguageFileSnapshotsEvictLeastRecentlyUsed(): void
    {
        $lang = $this->lang();
        $i18n = $this->i18n();
        $max = (new \ReflectionClassConstant(EnumI18n::class, 'DEFAULT_MAX_SNAPSHOTS'))->getValue();

        try {
            for ($i = 0; $i < $max; $i++) {
                $lang->setLangSet('snapshot-' . $i);
                $i18n->label(TestIntEnum::ADMIN);
            }

            // 清空描述缓存，确保 label() 走到语言快照的 LRU 提升逻辑。
            $this->setLabelItems($i18n, []);
            $lang->setLangSet('snapshot-0');
            $i18n->label(TestIntEnum::ADMIN);

            $lang->setLangSet('snapshot-new');
            $i18n->label(TestIntEnum::ADMIN);

            $snapshots = $this->snapshotItems($i18n);
            self::assertArrayHasKey('snapshot-0|enums', $snapshots);
            self::assertArrayNotHasKey('snapshot-1|enums', $snapshots);
            self::assertCount($max, $snapshots);
        } finally {
            $lang->setLangSet('zh-cn');
        }
    }

    public function testConfigurableCacheLimitsAreUsed(): void
    {
        $i18n = new EnumI18n($this->lang(), __DIR__ . '/lang', 2, 2);

        $i18n->label(TestIntEnum::ADMIN);
        $i18n->label(TestIntEnum::MODERATOR);
        $i18n->label(TestIntEnum::SUBSCRIBER);

        self::assertCount(2, $this->labelItems($i18n));
    }

    public function testStrictMissingLabelModeThrows(): void
    {
        $i18n = new EnumI18n($this->lang(), __DIR__ . '/lang', missingLabelMode: 'strict');

        $this->expectException(MissingLabelException::class);
        $this->expectExceptionMessage('Missing label for');
        $i18n->label(NoTranslationEnum::HTTP_NOT_FOUND);
    }

    public function testRejectsInvalidConstructorOptions(): void
    {
        try {
            new EnumI18n($this->lang(), __DIR__ . '/lang', 0);
            self::fail('Expected InvalidArgumentException for non-positive cache limit');
        } catch (\InvalidArgumentException) {
        }

        try {
            new EnumI18n($this->lang(), __DIR__ . '/lang', missingLabelMode: 'unknown');
            self::fail('Expected InvalidArgumentException for unknown missing label mode');
        } catch (\InvalidArgumentException) {
        }

        self::assertSame('管理员', $this->i18n()->label(TestIntEnum::ADMIN));
    }

    public function testFormatsNonAsciiCaseNameWithMultibyteTitleCase(): void
    {
        self::assertSame('Café', $this->i18n()->label(UnicodeNameEnum::CAFÉ));
    }

    public function testReportsInvalidTranslationEntries(): void
    {
        $entries = [];
        $i18n = $this->i18n();
        $i18n->setInvalidEntryListener(static function (array $entry) use (&$entries): void {
            $entries[] = $entry;
        });

        self::assertSame('Admin', $i18n->label(TestIntEnum::ADMIN, 'invalid'));
        self::assertSame([[
            'langset' => 'zh-cn',
            'group' => 'invalid',
            'class' => '',
            'case' => null,
            'reason' => '语言文件顶层不是数组',
        ]], $entries);
    }

    public function testThrowsOnInvalidTranslationEntryWhenEnabled(): void
    {
        $i18n = $this->i18n();
        $i18n->setInvalidEntryListener(null, true);

        $this->expectException(InvalidTranslationEntryException::class);
        $this->expectExceptionMessage('语言文件顶层不是数组');
        $i18n->label(TestIntEnum::ADMIN, 'invalid');
    }

    public function testEmptyDefaultGroupFallsBackForBothLabelEntryPoints(): void
    {
        $i18n = $this->i18n();

        self::assertSame('小写键就绪', $i18n->label(EmptyGroupEnum::READY));
        self::assertSame('小写键就绪', EmptyGroupEnum::READY->label($i18n));
        self::assertSame(['READY' => '小写键就绪'], EmptyGroupEnum::labels($i18n));
    }

    public function testDefaultMessagesKeysAreCaseInsensitive(): void
    {
        self::assertSame('小写键就绪', $this->i18n()->label(EmptyGroupEnum::READY));
    }

    public function testNonArrayDefaultMessagesAreReported(): void
    {
        $entries = [];
        $i18n = $this->i18n();
        $i18n->setInvalidEntryListener(static function (array $entry) use (&$entries): void {
            $entries[] = $entry;
        });

        self::assertSame('Ready', $i18n->label(NonArrayDefaultMessageEnum::READY));
        self::assertSame([[
            'langset' => 'zh-cn',
            'group' => 'enums',
            'class' => NonArrayDefaultMessageEnum::class,
            'case' => 'READY',
            'reason' => 'defaultMessages() 返回值不是数组',
        ]], $entries);
    }

    public function testInvalidDefaultMessageValuesAreReported(): void
    {
        $entries = [];
        $i18n = $this->i18n();
        $i18n->setInvalidEntryListener(static function (array $entry) use (&$entries): void {
            $entries[] = $entry;
        });

        self::assertSame('Ready', $i18n->label(InvalidDefaultMessageEnum::READY));
        self::assertSame('Failed', $i18n->label(InvalidDefaultMessageEnum::FAILED));
        self::assertSame([
            [
                'langset' => 'zh-cn',
                'group' => 'enums',
                'class' => InvalidDefaultMessageEnum::class,
                'case' => 'READY',
                'reason' => '内置文案不是非空字符串',
            ],
            [
                'langset' => 'zh-cn',
                'group' => 'enums',
                'class' => InvalidDefaultMessageEnum::class,
                'case' => 'FAILED',
                'reason' => '内置文案不是非空字符串',
            ],
        ], $entries);
    }

    public function testMalformedLanguageEntriesAreReported(): void
    {
        $entries = [];
        $i18n = $this->i18n();
        $i18n->setInvalidEntryListener(static function (array $entry) use (&$entries): void {
            $entries[] = $entry;
        });

        self::assertSame('有效文案', $i18n->label(TestIntEnum::SUBSCRIBER, 'malformed'));
        self::assertSame('Admin', $i18n->label(TestIntEnum::ADMIN, 'malformed'));
        self::assertSame('Moderator', $i18n->label(TestIntEnum::MODERATOR, 'malformed'));
        self::assertSame([
            [
                'langset' => 'zh-cn',
                'group' => 'malformed',
                'class' => 'NotAnArray',
                'case' => null,
                'reason' => '类条目不是数组',
            ],
            [
                'langset' => 'zh-cn',
                'group' => 'malformed',
                'class' => 'TestIntEnum',
                'case' => 'ADMIN',
                'reason' => '文案不是非空字符串',
            ],
            [
                'langset' => 'zh-cn',
                'group' => 'malformed',
                'class' => 'TestIntEnum',
                'case' => 'MODERATOR',
                'reason' => '文案不是非空字符串',
            ],
        ], $entries);
    }

    public function testRejectsZeroMaxSnapshots(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('cache limits must be positive integers');

        new EnumI18n($this->lang(), __DIR__ . '/lang', 256, 0);
    }

    public function testTryLabelReturnsLanguagePackText(): void
    {
        self::assertSame('管理员', $this->i18n()->tryLabel(TestIntEnum::ADMIN));
    }

    public function testTryLabelReturnsDefaultMessagesText(): void
    {
        self::assertSame('就绪', $this->i18n()->tryLabel(DefaultMessageEnum::READY));
    }

    public function testTryLabelReturnsNullWhenOnlyCaseNameFallbackExists(): void
    {
        $i18n = $this->i18n();

        self::assertSame('Http Not Found', $i18n->label(NoTranslationEnum::HTTP_NOT_FOUND));
        self::assertNull($i18n->tryLabel(NoTranslationEnum::HTTP_NOT_FOUND));
    }

    public function testTryLabelReturnsNullForNonAsciiCaseName(): void
    {
        $i18n = $this->i18n();

        self::assertSame('Café', $i18n->label(UnicodeNameEnum::CAFÉ));
        self::assertNull($i18n->tryLabel(UnicodeNameEnum::CAFÉ));
    }

    public function testTryLabelDoesNotThrowInStrictMode(): void
    {
        $i18n = new EnumI18n($this->lang(), __DIR__ . '/lang', missingLabelMode: 'strict');

        self::assertNull($i18n->tryLabel(NoTranslationEnum::HTTP_NOT_FOUND));

        $this->expectException(MissingLabelException::class);
        $i18n->label(NoTranslationEnum::HTTP_NOT_FOUND);
    }

    public function testTryLabelAfterLabelDoesNotReturnCachedFallback(): void
    {
        $i18n = $this->i18n();

        self::assertSame('Http Not Found', $i18n->label(NoTranslationEnum::HTTP_NOT_FOUND));

        self::assertNotSame([], $this->labelItems($i18n), 'label() 应已写入解析结果缓存');

        self::assertNull($i18n->tryLabel(NoTranslationEnum::HTTP_NOT_FOUND));
    }

    public function testTryLabelReturnsNullWhenGroupHasNoEntries(): void
    {
        self::assertNull($this->i18n()->tryLabel(NoTranslationEnum::READY, 'group-without-entries'));
    }

    public function testTryLabelReturnsTextEqualToCaseNameFallback(): void
    {
        // 文案内容恰好等于 case 名格式化结果时，仍属于「已配置文案」，
        // 不得因字符串相等而被判为未配置（下游适配器依赖该契约）。
        $i18n = $this->i18n();

        self::assertSame('Ready', $i18n->label(TitleCaseMessageEnum::READY));
        self::assertSame('Ready', $i18n->tryLabel(TitleCaseMessageEnum::READY));
    }

    private function snapshotStore(EnumI18n $i18n): SnapshotStore
    {
        $store = (new \ReflectionProperty(EnumI18n::class, 'snapshots'))->getValue($i18n);
        self::assertInstanceOf(SnapshotStore::class, $store);

        return $store;
    }

    /** @return array<array-key, mixed> */
    private function snapshotItems(EnumI18n $i18n): array
    {
        $items = (new \ReflectionProperty(SnapshotStore::class, 'items'))->getValue($this->snapshotStore($i18n));
        self::assertIsArray($items);

        return $items;
    }

    private function labelCache(EnumI18n $i18n): LabelCache
    {
        $cache = (new \ReflectionProperty(EnumI18n::class, 'labels'))->getValue($i18n);
        self::assertInstanceOf(LabelCache::class, $cache);

        return $cache;
    }

    /** @return array<array-key, mixed> */
    private function labelItems(EnumI18n $i18n): array
    {
        $items = (new \ReflectionProperty(LabelCache::class, 'items'))->getValue($this->labelCache($i18n));
        self::assertIsArray($items);

        return $items;
    }

    /** @param array<array-key, mixed> $items */
    private function setLabelItems(EnumI18n $i18n, array $items): void
    {
        (new \ReflectionProperty(LabelCache::class, 'items'))->setValue($this->labelCache($i18n), $items);
    }
}
