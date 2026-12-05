<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\contract;

use Initearth\ThinkEnums\i18n\EnumI18n;

/**
 * 可选契约：声明枚举的描述与内置文案能力。
 *
 * 枚举只 use EnumEnhance 即可获得全部能力；需要 instanceof 判断或 IDE 提示时再实现本接口。
 */
interface EnhancedEnum
{
    public const string DEFAULT_GROUP = 'enums';

    public function label(EnumI18n $i18n, string $group = self::DEFAULT_GROUP): string;

    /**
     * 返回当前枚举使用的默认语言分组，可由具体枚举覆写。
     */
    public static function defaultGroup(): string;

    /**
     * 按 case name 返回内置文案，优先级低于语言包，高于 name 回退。
     *
     * @return array<string, string>
     */
    public static function defaultMessages(string $group = self::DEFAULT_GROUP): array;
}
