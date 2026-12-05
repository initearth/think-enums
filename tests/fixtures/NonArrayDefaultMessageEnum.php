<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

/**
 * 不引入 EnumEnhance：仅用于覆盖 EnumI18n::fallback() 对非法返回值的诊断分支。
 */
enum NonArrayDefaultMessageEnum: int
{
    case READY = 1;

    public static function defaultMessages(string $group = 'enums'): string
    {
        return 'not an array';
    }
}
