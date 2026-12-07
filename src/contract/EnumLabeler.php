<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\contract;

use BackedEnum;

/**
 * 权威枚举文案契约：只返回真实配置的文案，不返回 case 名回退值。
 */
interface EnumLabeler
{
    public function tryLabel(BackedEnum $case, string $group = EnhancedEnum::DEFAULT_GROUP): ?string;
}
