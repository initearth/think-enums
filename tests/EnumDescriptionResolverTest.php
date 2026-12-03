<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\support\i18n\DescriptionCache;
use Initearth\ThinkEnums\support\i18n\EnumDescriptionResolver;
use Initearth\ThinkEnums\support\key\EnumTranslationKey;
use Initearth\ThinkEnums\tests\fixtures\CallbackTranslationProvider;
use Initearth\ThinkEnums\tests\fixtures\TestStringEnum;
use PHPUnit\Framework\TestCase;

final class EnumDescriptionResolverTest extends TestCase
{
    public function testScopedResolverDoesNotMutateAnotherResolver(): void
    {
        $key = EnumTranslationKey::forCase(TestStringEnum::ACTIVE, 'enums');
        $outer = new EnumDescriptionResolver(
            new CallbackTranslationProvider(static fn (string $item): ?string => $item === $key ? '外部' : null),
            new DescriptionCache()
        );
        $inner = new EnumDescriptionResolver(
            new CallbackTranslationProvider(static fn (string $item): ?string => $item === $key ? '作用域' : null),
            new DescriptionCache()
        );

        self::assertSame('作用域', TestStringEnum::ACTIVE->describe($inner));
        self::assertSame('外部', TestStringEnum::ACTIVE->describe($outer));
    }

    public function testNamespaceCombinesProviderIdentityAndCacheKey(): void
    {
        $resolver = new EnumDescriptionResolver(
            new CallbackTranslationProvider(static fn (): ?string => null),
            new DescriptionCache()
        );

        self::assertSame(CallbackTranslationProvider::class . '|', $resolver->namespace);
    }
}
