<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum NumericStringEnum: string
{
    use EnumEnhance;

    case ONE = '1';
    case TWO = '2';
}
