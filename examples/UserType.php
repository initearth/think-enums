<?php

declare(strict_types=1);

namespace app\enum;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
    case SUBSCRIBER = 2;

    /**
     * 语言包未命中时的兜底文案，可省略。
     */
    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return [
            'ADMINISTRATOR' => '管理员',
            'MODERATOR' => '主持人',
            'SUBSCRIBER' => '订阅用户',
        ];
    }
}
