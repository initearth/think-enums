<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum UnitEnumFixture
{
    use EnumEnhance;

    case ONLY;
}
