<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum RealLangIntEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case ENABLED = 1;
}
