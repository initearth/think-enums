<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\EnumEnhance;
use Initearth\ThinkEnums\EnhancedEnum;

enum TestIntEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMIN = 0;
    case MODERATOR = 1;
    case SUBSCRIBER = 2;
}
