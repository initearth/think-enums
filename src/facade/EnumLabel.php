<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\facade;

use Initearth\ThinkEnums\i18n\EnumI18n;
use think\Facade;

/**
 * 枚举描述门面，可选静态代理。
 *
 * @see EnumI18n
 * @mixin EnumI18n
 */
final class EnumLabel extends Facade
{
    protected static function getFacadeClass(): string
    {
        return EnumI18n::class;
    }
}
