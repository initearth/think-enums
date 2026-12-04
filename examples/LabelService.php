<?php

declare(strict_types=1);

namespace app\service;

use app\enum\UserType;
use Initearth\ThinkEnums\facade\EnumLabel;

/**
 * 可选：在服务发现完成后使用静态门面。
 */
final class LabelService
{
    public function administrator(): string
    {
        return EnumLabel::label(UserType::ADMINISTRATOR);
    }
}
