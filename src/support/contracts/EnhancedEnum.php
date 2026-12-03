<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\support\contracts;

/**
 * 枚举增强聚合契约，由 {@see \Initearth\ThinkEnums\support\traits\EnumEnhance} 提供实现。
 *
 * 本接口只做能力组合；实现此接口的枚举必须是 int 或 string backed，unit enum 不受支持。
 */
interface EnhancedEnum extends \BackedEnum, ComparableEnum, DescribableEnum, ExportableEnum, ResolvableEnum
{
}
