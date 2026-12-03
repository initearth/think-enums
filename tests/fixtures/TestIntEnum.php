<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum TestIntEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMIN = 0;
    case MODERATOR = 1;
    case SUBSCRIBER = 2;
}
