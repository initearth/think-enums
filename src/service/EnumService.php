<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\service;

use Initearth\ThinkEnums\i18n\EnumI18n;
use think\App;
use think\event\HttpEnd;
use think\Service;

/**
 * ThinkPHP 8.1 服务：绑定描述服务，并在请求结束时清理实例缓存。
 */
final class EnumService extends Service
{
    public function register(): void
    {
        $this->app->bind(EnumI18n::class, static function (App $app): EnumI18n {
            $configured = $app->config->get('lang.lang_path') ?? $app->config->get('lang_path');
            $langPath = is_string($configured) && $configured !== ''
                ? $configured
                : rtrim($app->getAppPath(), '/\\') . DIRECTORY_SEPARATOR . 'lang';

            return new EnumI18n($app->make('lang'), rtrim($langPath, '/\\'));
        });
    }

    public function boot(): void
    {
        $this->app->event->listen(HttpEnd::class, function (): void {
            if ($this->app->exists(EnumI18n::class)) {
                $this->app->make(EnumI18n::class)->clear();
            }
        });
    }
}
