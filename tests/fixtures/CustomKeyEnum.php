<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum CustomKeyEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case ACTIVE = 'active';
}
