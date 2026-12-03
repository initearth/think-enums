<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum TestStringEnum: string
{
    use EnumEnhance;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
