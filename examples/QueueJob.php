<?php

declare(strict_types=1);

namespace app\job;

use app\enum\UserType;
use Initearth\ThinkEnums\i18n\EnumI18n;

/**
 * 队列或 CLI 常驻进程不会触发 HttpEnd，需要在任务边界清理缓存。
 */
final class QueueJob
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function handle(): void
    {
        $labels = UserType::labels($this->i18n);

        foreach ($labels as $label) {
            // 输出报表或写入文件。
        }

        $this->i18n->clear();
    }
}
