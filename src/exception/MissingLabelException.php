<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\exception;

/**
 * 严格模式下未找到语言包文案与内置文案时抛出。
 */
final class MissingLabelException extends \RuntimeException implements ThinkEnumsException
{
}
