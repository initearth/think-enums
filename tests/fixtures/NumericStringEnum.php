<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum NumericStringEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case ONE = '1';
    case TWO = '2';
}
