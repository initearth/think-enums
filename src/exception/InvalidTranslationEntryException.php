<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\exception;

/**
 * 翻译源返回非法条目时抛出；仅在启用严格诊断时生效。
 */
final class InvalidTranslationEntryException extends \InvalidArgumentException implements ThinkEnumsException
{
}
