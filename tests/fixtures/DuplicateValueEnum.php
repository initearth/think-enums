<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;
use Initearth\ThinkEnums\contract\EnhancedEnum;

enum DuplicateValueEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case FIRST = 1;
    case SECOND = 1;

    public static function defaultMessages(string $group = 'enums'): array
    {
        return ['FIRST' => '第一', 'SECOND' => '第二'];
    }
}
