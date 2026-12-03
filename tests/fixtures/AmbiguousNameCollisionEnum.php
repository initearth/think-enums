<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum AmbiguousNameCollisionEnum: string
{
    use EnumEnhance;

    case dup = 'x';
    case OTHER = 'dup';
}
