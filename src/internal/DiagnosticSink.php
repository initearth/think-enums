<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

use Initearth\ThinkEnums\exception\InvalidTranslationEntryException;

/**
 * 非法翻译条目的诊断出口。
 *
 * @internal
 *
 * 把「是否上报」与「是否抛异常」从 EnumI18n 中隔离，
 * 便于替换诊断策略而不触碰文案解析逻辑。
 */
final class DiagnosticSink
{
    /** @var null|\Closure(array{langset: string, group: string, class: string, case: string|null, reason: string}): void */
    private ?\Closure $listener = null;

    private bool $throwOnInvalid = false;

    /**
     * @param null|\Closure(array{langset: string, group: string, class: string, case: string|null, reason: string}): void $listener
     */
    public function setListener(?\Closure $listener, bool $throwOnInvalid = false): void
    {
        $this->listener = $listener;
        $this->throwOnInvalid = $throwOnInvalid;
    }

    /**
     * @param array{langset: string, group: string, class: string, case: string|null, reason: string} $entry
     */
    public function report(array $entry): void
    {
        $this->listener?->__invoke($entry);

        if (!$this->throwOnInvalid) {
            return;
        }

        $target = $entry['class'] === ''
            ? '(root)'
            : $entry['class'] . ($entry['case'] === null ? '' : '::' . $entry['case']);

        throw new InvalidTranslationEntryException(sprintf(
            'Invalid translation entry for %s|%s %s: %s',
            $entry['langset'],
            $entry['group'],
            $target,
            $entry['reason'],
        ));
    }
}
