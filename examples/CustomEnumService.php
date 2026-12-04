<?php

declare(strict_types=1);

namespace app\service;

use Initearth\ThinkEnums\i18n\EnumI18n;
use think\Service;

/**
 * 可选：语言文件不在项目根目录 lang/ 时，覆盖包服务的默认绑定。
 *
 * 将此类注册到应用的服务配置后，服务发现注册的 EnumI18n 绑定会被覆盖。
 */
final class CustomEnumService extends Service
{
    public function register(): void
    {
        $this->app->instance(EnumI18n::class, new EnumI18n(
            $this->app->make('lang'),
            $this->app->getRootPath() . 'resources' . DIRECTORY_SEPARATOR . 'lang'
        ));
    }
}
