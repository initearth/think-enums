<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum UnicodeNameEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case CAFÉ = 1;
}
