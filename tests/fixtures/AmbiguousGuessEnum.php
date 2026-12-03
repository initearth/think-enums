<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum AmbiguousGuessEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case NAME = 'VALUE';
    case VALUE = 'other';
}
