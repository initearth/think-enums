<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\EnumEnhance;

enum EmptyGroupEnum: int
{
    use EnumEnhance;

    case READY = 1;

    public static function defaultGroup(): string
    {
        return '';
    }

    public static function defaultMessages(string $group = 'enums'): array
    {
        return ['ready' => '小写键就绪'];
    }
}
