<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum CustomGroupEnum: int implements EnhancedEnum
{
    use EnumEnhance;

    public const string DEFAULT_GROUP = 'team';

    case OWNER = 1;
    case MEMBER = 2;

    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return ['OWNER' => 'group:' . $group, 'MEMBER' => 'group:' . $group];
    }
}
