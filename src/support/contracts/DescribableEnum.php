<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\support\contracts;

use Initearth\ThinkEnums\support\i18n\EnumDescriptionResolver;

/**
 * 提供基于翻译的描述与描述导出能力。
 */
interface DescribableEnum
{
    public const string DEFAULT_LOCALIZATION_GROUP = 'enums';

    /**
     * 返回当前 case 的描述文案，未配置翻译时回退为内置文案或 name 生成的文案。
     */
    public function describe(
        EnumDescriptionResolver $descriptions,
        string $localizationGroup = self::DEFAULT_LOCALIZATION_GROUP,
    ): string;

    /**
     * @return array<string, string>
     */
    public static function labels(
        EnumDescriptionResolver $descriptions,
        string $localizationGroup = self::DEFAULT_LOCALIZATION_GROUP,
    ): array;

    /**
     * @return list<array{name: string, value: int|string, description: string}>
     */
    public static function toArray(
        EnumDescriptionResolver $descriptions,
        string $localizationGroup = self::DEFAULT_LOCALIZATION_GROUP,
    ): array;

    /**
     * @return list<array{label: string, value: int|string}>
     */
    public static function options(
        EnumDescriptionResolver $descriptions,
        string $localizationGroup = self::DEFAULT_LOCALIZATION_GROUP,
    ): array;

    /**
     * @return array<int|string, string>
     */
    public static function toSelectArray(
        EnumDescriptionResolver $descriptions,
        string $localizationGroup = self::DEFAULT_LOCALIZATION_GROUP,
    ): array;
}
