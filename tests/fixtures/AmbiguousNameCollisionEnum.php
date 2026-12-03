<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum AmbiguousNameCollisionEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case dup = 'x';
    case A = 'dup';
    case B = 'dup';
}
