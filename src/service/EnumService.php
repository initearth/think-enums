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
    /** @var null|\Closure(string, array<string, mixed>): void */
    private ?\Closure $debugListener = null;

    private int $clearCount = 0;

    public function setDebugListener(?\Closure $listener): void
    {
        $this->debugListener = $listener;
    }

    public function register(): void
    {
        $this->app->bind(EnumI18n::class, function (App $app): EnumI18n {
            // 顶层 lang_path 需从完整配置读取：Config::get() 对单段键走 pull(): array，
            // 直接 get('lang_path') 在值为字符串时会抛 TypeError。
            $allConfig = $app->config->get();
            $topLevel = is_array($allConfig) ? ($allConfig['lang_path'] ?? null) : null;
            $configured = $app->config->get('lang.lang_path') ?? $topLevel;
            $langPath = is_string($configured) && $configured !== ''
                ? $configured
                : rtrim($app->getAppPath(), '/\\') . DIRECTORY_SEPARATOR . 'lang';
            $langPath = rtrim($langPath, '/\\');

            $this->debug('resolve', ['langPath' => $langPath]);

            return new EnumI18n($app->make('lang'), $langPath);
        });
    }

    public function boot(): void
    {
        $this->app->event->listen(HttpEnd::class, function (): void {
            $exists = $this->app->exists(EnumI18n::class);
            if ($exists) {
                ++$this->clearCount;
                $this->app->make(EnumI18n::class)->clear();
            }

            $this->debug('clear', ['cleared' => $exists, 'count' => $this->clearCount]);
        });
    }

    /**
     * @param array<string, mixed> $context
     */
    private function debug(string $event, array $context): void
    {
        $listener = $this->debugListener;
        if ($listener !== null) {
            $listener($event, $context);
        }
    }
}
