<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures\Other;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

/**
 * 与 tests\fixtures\TestIntEnum 同名，验证完整类名优先于短类名匹配。
 */
enum TestIntEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMIN = 0;
    case GUEST = 1;
}
