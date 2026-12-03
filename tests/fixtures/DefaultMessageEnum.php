<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum DefaultMessageEnum: int
{
    use EnumEnhance;

    case READY = 1;
    case FAILED = 2;
    case GROUP = 3;

    public static function defaultMessages(string $group = 'enums'): array
    {
        return ['READY' => '就绪', 'FAILED' => '失败', 'GROUP' => $group];
    }
}
