<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum DuplicateStringValueEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case FIRST = '1';
    case SECOND = '1';
}
