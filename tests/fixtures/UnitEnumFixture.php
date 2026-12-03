<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum UnitEnumFixture
{
    use EnumEnhance;

    case X;
}
