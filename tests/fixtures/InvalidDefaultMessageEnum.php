<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum InvalidDefaultMessageEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case READY = 1;
    case FAILED = 2;

    public static function defaultMessages(string $group = 'enums'): array
    {
        return ['READY' => '', 'FAILED' => 42];
    }
}
