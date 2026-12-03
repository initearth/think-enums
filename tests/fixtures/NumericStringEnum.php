<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum NumericStringEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case ONE = '1';
    case LEAD = '01';
}
