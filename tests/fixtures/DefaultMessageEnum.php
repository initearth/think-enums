<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum DefaultMessageEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case ACTIVE = 1;
    case INACTIVE = 0;

    /**
     * @return array<int|string, string>
     */
    protected static function defaultMessages(string $localizationGroup): array
    {
        return [
            1 => '内置启用',
            'i:0' => '内置停用',
        ];
    }
}
