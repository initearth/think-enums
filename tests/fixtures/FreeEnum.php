<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

/**
 * 只使用 trait、不实现 EnhancedEnum，验证 implements 自由。
 */
enum FreeEnum: int
{
    use EnumEnhance;

    case ONE = 1;
    case TWO = 2;
}
