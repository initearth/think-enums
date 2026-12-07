<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

/**
 * 内置文案恰好等于 case 名格式化结果的夹具。
 *
 * 用于锁定 tryLabel() 的契约：文案来源是「已配置」时，即使内容与回退值相同也应返回文案。
 */
enum TitleCaseMessageEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case READY = 1;

    public static function defaultMessages(string $group = 'enums'): array
    {
        return $group === 'enums' ? ['READY' => 'Ready'] : [];
    }
}
