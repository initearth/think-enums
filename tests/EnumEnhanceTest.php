<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\enums\DuplicatePolicy;
use Initearth\ThinkEnums\enums\ResolveMode;
use Initearth\ThinkEnums\exception\DuplicateValueException;
use Initearth\ThinkEnums\exception\InvalidTranslationEntryException;
use Initearth\ThinkEnums\exception\MissingLabelException;
use Initearth\ThinkEnums\exception\ThinkEnumsException;
use Initearth\ThinkEnums\tests\fixtures\AmbiguousNameCollisionEnum;
use Initearth\ThinkEnums\tests\fixtures\CustomGroupEnum;
use Initearth\ThinkEnums\tests\fixtures\DuplicateValueEnum;
use Initearth\ThinkEnums\tests\fixtures\FreeEnum;
use Initearth\ThinkEnums\tests\fixtures\NumericStringEnum;
use Initearth\ThinkEnums\tests\fixtures\TestIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TestStringEnum;
use Initearth\ThinkEnums\tests\fixtures\UnitEnumFixture;
use Initearth\ThinkEnums\tests\fixtures\ZeroCaseEnum;

final class EnumEnhanceTest extends TestCase
{
    public function testCustomExceptionsImplementMarkerInterface(): void
    {
        self::assertInstanceOf(
            ThinkEnumsException::class,
            DuplicateValueException::forValue(TestIntEnum::class, 999)
        );
        self::assertInstanceOf(ThinkEnumsException::class, new MissingLabelException('missing'));
        self::assertInstanceOf(ThinkEnumsException::class, new InvalidTranslationEntryException('invalid'));
    }

    public function testNativeValueErrorsDoNotImplementMarkerInterface(): void
    {
        try {
            TestIntEnum::fromName('MISSING');
            self::fail('Expected ValueError for missing name');
        } catch (\ValueError $error) {
            self::assertNotInstanceOf(ThinkEnumsException::class, $error);
        }
    }

    public function testZeroCaseEnumHasEmptySemanticResults(): void
    {
        self::assertSame([], ZeroCaseEnum::names());
        self::assertSame([], ZeroCaseEnum::values());
        self::assertSame([], ZeroCaseEnum::map());
        self::assertSame([], ZeroCaseEnum::mapByValueKey());
        self::assertFalse(ZeroCaseEnum::hasName('ANY'));
        self::assertFalse(ZeroCaseEnum::hasValue(1));
        self::assertNull(ZeroCaseEnum::tryFromName('ANY'));
        self::assertNull(ZeroCaseEnum::tryFromValue(1));
    }

    public function testIsAnyWithEmptyListReturnsFalse(): void
    {
        self::assertFalse(TestIntEnum::ADMIN->isAny([]));
    }

    public function testNamesAndValues(): void
    {
        self::assertSame(['ADMIN', 'MODERATOR', 'SUBSCRIBER'], TestIntEnum::names());
        self::assertSame([0, 1, 2], TestIntEnum::values());
    }

    public function testHasNameAndHasValue(): void
    {
        self::assertTrue(TestIntEnum::hasName('ADMIN'));
        self::assertFalse(TestIntEnum::hasName('admin'));
        self::assertTrue(TestIntEnum::hasValue(1));
        self::assertFalse(TestIntEnum::hasValue('1'));
        self::assertTrue(NumericStringEnum::hasValue('1'));
        self::assertFalse(NumericStringEnum::hasValue(1));
    }

    public function testFromNameAndFromValue(): void
    {
        self::assertSame(TestIntEnum::ADMIN, TestIntEnum::fromName('ADMIN'));
        self::assertSame(TestIntEnum::ADMIN, TestIntEnum::fromValue(0));
        self::assertSame(NumericStringEnum::ONE, NumericStringEnum::fromValue('1'));
    }

    public function testFromNameThrowsForMissingName(): void
    {
        $this->expectException(\ValueError::class);
        TestIntEnum::fromName('missing');
    }

    public function testFromValueThrowsForTypeMismatch(): void
    {
        $this->expectException(\ValueError::class);
        TestIntEnum::fromValue('1');
    }

    public function testGuessPrefersName(): void
    {
        self::assertSame(AmbiguousNameCollisionEnum::dup, AmbiguousNameCollisionEnum::guess('dup'));
    }

    public function testResolveMatrixKeepsGuessAndResolveEquivalent(): void
    {
        /** @var array<string, array{key: int|string, case: ?TestIntEnum}> $scenarios */
        $scenarios = [
            'name' => ['key' => 'ADMIN', 'case' => TestIntEnum::ADMIN],
            'value' => ['key' => 0, 'case' => TestIntEnum::ADMIN],
            'unknown-string' => ['key' => 'missing', 'case' => null],
            'unknown-value' => ['key' => 99, 'case' => null],
            'numeric-string' => ['key' => '0', 'case' => null],
        ];

        foreach ($scenarios as $name => $scenario) {
            $key = $scenario['key'];
            $expected = $scenario['case'];

            self::assertSame($expected, TestIntEnum::tryGuess($key), $name);
            self::assertSame($expected, TestIntEnum::tryResolve($key, ResolveMode::AUTO), $name);

            foreach ([ResolveMode::AUTO, ResolveMode::NAME, ResolveMode::VALUE] as $mode) {
                $modeExpected = match ($mode) {
                    ResolveMode::AUTO  => $expected,
                    ResolveMode::NAME  => is_string($key) && $key === 'ADMIN' ? TestIntEnum::ADMIN : null,
                    ResolveMode::VALUE => $key === 0 ? TestIntEnum::ADMIN : null,
                };
                $message = "$name/{$mode->value}";

                self::assertSame($modeExpected, TestIntEnum::tryResolve($key, $mode), $message);

                /** @var list<\Closure(): TestIntEnum> $calls */
                $calls = $mode === ResolveMode::AUTO
                    ? [
                        static fn () => TestIntEnum::guess($key),
                        static fn () => TestIntEnum::resolve($key, $mode),
                    ]
                    : [static fn () => TestIntEnum::resolve($key, $mode)];

                $this->assertResolveOutcome($calls, $modeExpected, $message);
            }
        }
    }

    /**
     * @param list<\Closure(): TestIntEnum> $calls
     */
    private function assertResolveOutcome(array $calls, ?TestIntEnum $expected, string $message): void
    {
        if ($expected !== null) {
            foreach ($calls as $call) {
                self::assertSame($expected, $call(), $message);
            }

            return;
        }

        foreach ($calls as $call) {
            try {
                $call();
                self::fail("Expected ValueError for $message");
            } catch (\ValueError $error) {
                self::assertStringContainsString('enum', $error->getMessage(), $message);
            }
        }
    }

    public function testResolveModes(): void
    {
        self::assertSame(TestIntEnum::ADMIN, TestIntEnum::resolve('ADMIN'));
        self::assertSame(TestIntEnum::ADMIN, TestIntEnum::resolve(0, ResolveMode::VALUE));
        self::assertNull(TestIntEnum::tryResolve(0, ResolveMode::NAME));
    }

    public function testResolveThrowsForInvalidInput(): void
    {
        $this->expectException(\ValueError::class);
        TestIntEnum::resolve(0, ResolveMode::NAME);
    }

    public function testResolveNameRejectsUnknownString(): void
    {
        $this->expectException(\ValueError::class);
        TestIntEnum::resolve('missing', ResolveMode::NAME);
    }

    public function testGuessResolvesNumericStringBackingValue(): void
    {
        self::assertSame(NumericStringEnum::ONE, NumericStringEnum::guess('1'));
    }

    public function testDuplicateValueIsAmbiguous(): void
    {
        self::assertTrue(DuplicateValueEnum::hasAmbiguousValue(1));
        self::assertFalse(DuplicateValueEnum::hasValue(1));
        self::assertNull(DuplicateValueEnum::tryFromValue(1));
        self::assertNull(DuplicateValueEnum::tryGuess(1));
        self::assertNull(DuplicateValueEnum::tryResolve(1));
        self::assertNull(DuplicateValueEnum::tryResolve(1, ResolveMode::VALUE));

        $this->expectException(DuplicateValueException::class);
        DuplicateValueEnum::fromValue(1);
    }

    public function testAssertUniqueValuesReportsActualValue(): void
    {
        $this->expectException(DuplicateValueException::class);
        $this->expectExceptionMessage('duplicate backing values: 1 (FIRST, SECOND)');
        DuplicateValueEnum::assertUniqueValues();
    }

    public function testDuplicateValueExceptionFactories(): void
    {
        $forValue = DuplicateValueException::forValue(TestIntEnum::class, 1);
        self::assertInstanceOf(\ValueError::class, $forValue);
        self::assertStringContainsString('duplicate backing value 1', $forValue->getMessage());
        self::assertStringContainsString('use a case name instead', $forValue->getMessage());

        $legacy = DuplicateValueException::forEnum(DuplicateValueEnum::class, ['i:1' => 1]);
        self::assertStringContainsString('duplicate backing values (1)', $legacy->getMessage());

        $withNames = DuplicateValueException::forEnum(
            DuplicateValueEnum::class,
            ['i:1' => 1],
            ['i:1' => ['FIRST', 'SECOND']]
        );
        self::assertStringContainsString('duplicate backing values: 1 (FIRST, SECOND)', $withNames->getMessage());
    }

    public function testResolveAndGuessRejectAmbiguousValue(): void
    {
        $calls = [
            static fn () => DuplicateValueEnum::resolve(1),
            static fn () => DuplicateValueEnum::resolve(1, ResolveMode::VALUE),
            static fn () => DuplicateValueEnum::guess(1),
        ];

        foreach ($calls as $call) {
            try {
                $call();
                self::fail('Expected DuplicateValueException');
            } catch (DuplicateValueException $e) {
                self::assertStringContainsString('duplicate backing value 1', $e->getMessage());
            }
        }
    }

    public function testGuessAndResolveAutoShareFailureMessage(): void
    {
        $messages = [];
        foreach ([
            static fn () => DuplicateValueEnum::guess(2),
            static fn () => DuplicateValueEnum::resolve(2),
        ] as $call) {
            try {
                $call();
                self::fail('Expected ValueError');
            } catch (\ValueError $e) {
                $messages[] = $e->getMessage();
            }
        }

        self::assertCount(2, $messages);
        self::assertSame($messages[0], $messages[1]);
        self::assertStringContainsString('is illegal for enum', $messages[0]);
    }

    public function testDuplicateValueExceptionForValueCanIncludeDetails(): void
    {
        $exception = DuplicateValueException::forValue(TestIntEnum::class, 1, 'Other invalid values: int 99');

        self::assertStringContainsString(
            'use a case name instead; Other invalid values: int 99',
            $exception->getMessage()
        );
    }

    public function testFromValuesPreservesAggregatedErrorsBeforeAmbiguousValue(): void
    {
        try {
            DuplicateValueEnum::fromValues([99, 1]);
            self::fail('Expected DuplicateValueException');
        } catch (DuplicateValueException $e) {
            self::assertStringContainsString('duplicate backing value 1', $e->getMessage());
            self::assertStringContainsString('int 99 is not a valid backing value', $e->getMessage());
        }
    }

    public function testExportPoliciesHonorSkipKeepAndThrow(): void
    {
        $i18n = $this->i18n();

        self::assertSame([], DuplicateValueEnum::map());
        self::assertSame([1 => DuplicateValueEnum::fromName('SECOND')], DuplicateValueEnum::map(DuplicatePolicy::KEEP));
        self::assertSame([], DuplicateValueEnum::mapByValueKey());
        self::assertSame(
            ['i:1' => DuplicateValueEnum::fromName('SECOND')],
            DuplicateValueEnum::mapByValueKey(DuplicatePolicy::KEEP)
        );

        self::assertSame([], DuplicateValueEnum::labels($i18n, 'enums', DuplicatePolicy::SKIP));
        self::assertSame([
            'FIRST' => '语言包第一',
            'SECOND' => '语言包第二',
        ], DuplicateValueEnum::labels($i18n));
        self::assertSame([], DuplicateValueEnum::toArray($i18n, 'enums', DuplicatePolicy::SKIP));
        self::assertCount(2, DuplicateValueEnum::toArray($i18n));

        self::assertSame([], DuplicateValueEnum::options($i18n));
        self::assertSame([
            ['label' => '语言包第一', 'value' => 1],
            ['label' => '语言包第二', 'value' => 1],
        ], DuplicateValueEnum::options($i18n, 'enums', DuplicatePolicy::KEEP));

        self::assertSame([], DuplicateValueEnum::toSelectArray($i18n, 'enums', DuplicatePolicy::SKIP));
        self::assertSame(
            [1 => '语言包第二'],
            DuplicateValueEnum::toSelectArray($i18n, 'enums', DuplicatePolicy::KEEP)
        );
        self::assertSame([], DuplicateValueEnum::toSelectArrayByValueKey($i18n, 'enums', DuplicatePolicy::SKIP));
        self::assertSame(
            ['i:1' => '语言包第二'],
            DuplicateValueEnum::toSelectArrayByValueKey($i18n, 'enums', DuplicatePolicy::KEEP)
        );

        foreach ([
            static fn () => DuplicateValueEnum::map(DuplicatePolicy::THROW),
            static fn () => DuplicateValueEnum::mapByValueKey(DuplicatePolicy::THROW),
            static fn () => DuplicateValueEnum::labels($i18n, 'enums', DuplicatePolicy::THROW),
            static fn () => DuplicateValueEnum::toArray($i18n, 'enums', DuplicatePolicy::THROW),
            static fn () => DuplicateValueEnum::options($i18n, 'enums', DuplicatePolicy::THROW),
            static fn () => DuplicateValueEnum::toSelectArray($i18n, 'enums'),
            static fn () => DuplicateValueEnum::toSelectArrayByValueKey($i18n, 'enums'),
        ] as $call) {
            try {
                $call();
                self::fail('Expected DuplicateValueException');
            } catch (DuplicateValueException) {
            }
        }
    }

    public function testAllHttpStatusCodesCanBeChecked(): void
    {
        self::assertTrue(\Initearth\ThinkEnums\enums\HttpStatusCode::hasValue(404));
    }

    public function testFromValuesPreservesOrderAndReturnsEmptyList(): void
    {
        self::assertSame([], TestIntEnum::fromValues([]));
        self::assertSame(
            [TestIntEnum::SUBSCRIBER, TestIntEnum::ADMIN, TestIntEnum::MODERATOR],
            TestIntEnum::fromValues([2, 0, 1]),
        );
    }

    public function testFromValuesAggregatesErrors(): void
    {
        $this->expectException(\ValueError::class);
        $this->expectExceptionMessage('99 is not a valid backing value');
        TestIntEnum::fromValues([0, 99]);
    }

    public function testFromValuesReportsValueTypes(): void
    {
        try {
            TestIntEnum::fromValues([99, '99']);
            self::fail('Expected ValueError');
        } catch (\ValueError $e) {
            self::assertStringContainsString('int 99 is not a valid backing value', $e->getMessage());
            self::assertStringContainsString("string '99' is not a valid backing value", $e->getMessage());
        }
    }

    public function testFromValuesRejectsNonBackingTypes(): void
    {
        $this->expectException(\ValueError::class);
        $this->expectExceptionMessage('bool is not a valid backing value');
        TestIntEnum::fromValues([0, true]);
    }

    public function testFromValuesRejectsAmbiguousValue(): void
    {
        $this->expectException(DuplicateValueException::class);
        DuplicateValueEnum::fromValues([1]);
    }

    public function testMapSkipsAmbiguousValues(): void
    {
        self::assertSame([], DuplicateValueEnum::map());
        self::assertSame([0 => TestIntEnum::ADMIN, 1 => TestIntEnum::MODERATOR, 2 => TestIntEnum::SUBSCRIBER], TestIntEnum::map());
    }

    public function testOptionsSkipsAmbiguousValuesLikeMap(): void
    {
        self::assertSame([], DuplicateValueEnum::options($this->i18n()));
    }

    public function testStrictExportsRejectAmbiguousValues(): void
    {
        try {
            DuplicateValueEnum::mapStrict();
            self::fail('Expected DuplicateValueException from mapStrict()');
        } catch (DuplicateValueException) {
        }

        try {
            DuplicateValueEnum::optionsStrict($this->i18n());
            self::fail('Expected DuplicateValueException from optionsStrict()');
        } catch (DuplicateValueException) {
        }

        self::assertSame([0 => TestIntEnum::ADMIN, 1 => TestIntEnum::MODERATOR, 2 => TestIntEnum::SUBSCRIBER], TestIntEnum::mapStrict());
        self::assertSame([
            ['label' => '管理员', 'value' => 0],
            ['label' => '主持人', 'value' => 1],
            ['label' => '订阅用户', 'value' => 2],
        ], TestIntEnum::optionsStrict($this->i18n()));
    }

    public function testValueKeyDistinguishesIntAndString(): void
    {
        self::assertSame('i:1', TestIntEnum::valueKey(1));
        self::assertSame('s:1', NumericStringEnum::valueKey('1'));
        self::assertNotSame(TestIntEnum::valueKey(1), NumericStringEnum::valueKey('1'));
    }

    public function testMapByValueKeyPreservesValueType(): void
    {
        self::assertSame([
            's:1' => NumericStringEnum::ONE,
            's:2' => NumericStringEnum::TWO,
        ], NumericStringEnum::mapByValueKey());
        self::assertSame([
            'i:0' => TestIntEnum::ADMIN,
            'i:1' => TestIntEnum::MODERATOR,
            'i:2' => TestIntEnum::SUBSCRIBER,
        ], TestIntEnum::mapByValueKey());
        self::assertSame([], DuplicateValueEnum::mapByValueKey());
    }

    public function testIsAndIsAny(): void
    {
        $case = TestIntEnum::ADMIN;
        self::assertTrue($case->is(TestIntEnum::ADMIN));
        self::assertTrue($case->isNot(TestIntEnum::MODERATOR));
        self::assertTrue($case->isAny([TestIntEnum::SUBSCRIBER, $case]));
        self::assertFalse($case->isAny([TestIntEnum::MODERATOR]));
        self::assertFalse($case->is(TestStringEnum::ACTIVE));
    }

    public function testLabelAndExports(): void
    {
        $i18n = $this->i18n();

        self::assertSame('管理员', TestIntEnum::ADMIN->label($i18n));
        self::assertSame([
            'ADMIN' => '管理员',
            'MODERATOR' => '主持人',
            'SUBSCRIBER' => '订阅用户',
        ], TestIntEnum::labels($i18n));
        self::assertSame([
            ['label' => '管理员', 'value' => 0],
            ['label' => '主持人', 'value' => 1],
            ['label' => '订阅用户', 'value' => 2],
        ], TestIntEnum::options($i18n));
        self::assertSame([
            0 => '管理员',
            1 => '主持人',
            2 => '订阅用户',
        ], TestIntEnum::toSelectArray($i18n));
        self::assertSame('管理员', TestIntEnum::toArray($i18n)[0]['description']);
    }

    public function testDefaultGroupCanBeOverridden(): void
    {
        $i18n = $this->i18n();

        self::assertSame('team', CustomGroupEnum::defaultGroup());
        self::assertSame('团队负责人', CustomGroupEnum::OWNER->label($i18n));
        self::assertSame('团队负责人', $i18n->label(CustomGroupEnum::OWNER));
        self::assertSame('团队负责人', CustomGroupEnum::OWNER->label($i18n, 'ENUMS'));
        self::assertSame('group:team', CustomGroupEnum::MEMBER->label($i18n));
        self::assertSame([['label' => '团队负责人', 'value' => 1], ['label' => 'group:team', 'value' => 2]], CustomGroupEnum::options($i18n));
    }

    public function testToSelectArrayByValueKeyPreservesValueType(): void
    {
        $i18n = $this->i18n();

        self::assertSame([
            's:1' => 'One',
            's:2' => 'Two',
        ], NumericStringEnum::toSelectArrayByValueKey($i18n));
        self::assertSame([
            'i:0' => '管理员',
            'i:1' => '主持人',
            'i:2' => '订阅用户',
        ], TestIntEnum::toSelectArrayByValueKey($i18n));
    }

    public function testToSelectArrayByValueKeyRejectsAmbiguousValues(): void
    {
        $this->expectException(DuplicateValueException::class);
        DuplicateValueEnum::toSelectArrayByValueKey($this->i18n());
    }

    public function testStringBackedValuesArePreserved(): void
    {
        $options = TestStringEnum::options($this->i18n());
        self::assertSame('active', $options[0]['value']);
        self::assertSame('激活', $options[0]['label']);
    }

    public function testTraitWorksWithoutInterface(): void
    {
        self::assertFalse($this->implementsInterface(FreeEnum::class, EnhancedEnum::class));
        self::assertSame([1, 2], FreeEnum::values());
        self::assertSame('One', FreeEnum::ONE->label($this->i18n()));
    }

    public function testUnitEnumIsRejected(): void
    {
        $this->expectException(\LogicException::class);
        UnitEnumFixture::names();
    }

    public function testTryMethodsReturnNullInsteadOfThrowing(): void
    {
        self::assertNull(TestIntEnum::tryFromName('missing'));
        self::assertNull(TestIntEnum::tryFromValue(99));
        self::assertNull(TestIntEnum::tryGuess(99));
    }

    private function implementsInterface(string $class, string $interface): bool
    {
        return in_array($interface, class_implements($class) ?: [], true);
    }
}
