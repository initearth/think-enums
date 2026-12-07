<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum NoTranslationEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case HTTP_NOT_FOUND = 404;
    case READY = 1;
}
