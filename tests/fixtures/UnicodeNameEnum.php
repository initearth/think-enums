<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum UnicodeNameEnum: int
{
    use EnumEnhance;

    case CAFÉ = 1;
}
