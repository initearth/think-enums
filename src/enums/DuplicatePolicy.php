<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\enums;

/**
 * 导出时遇到重复 backing value 的处理策略。
 */
enum DuplicatePolicy: string
{
    /** 跳过所有歧义值对应的 case。 */
    case SKIP = 'skip';

    /** 保留全部 case，重复键由 PHP 数组规则决定最终结果。 */
    case KEEP = 'keep';

    /** 抛 DuplicateValueException，拒绝含歧义值的枚举定义。 */
    case THROW = 'throw';
}
