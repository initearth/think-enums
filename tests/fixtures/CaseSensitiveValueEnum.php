<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\EnhancedEnum;
use Initearth\ThinkEnums\support\traits\EnumEnhance;

enum CaseSensitiveValueEnum: string implements EnhancedEnum
{
    use EnumEnhance;

    case DRAFT = 'Draft';
    case PUBLISHED = 'draft';
}
