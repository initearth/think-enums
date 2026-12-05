<?php

declare(strict_types=1);

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\enums\HttpStatusCode;
use Initearth\ThinkEnums\enums\ResolveMode;
use Initearth\ThinkEnums\exception\DuplicateValueException;
use Initearth\ThinkEnums\facade\EnumLabel;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\service\EnumService;
use Initearth\ThinkEnums\support\EnumEnhance;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/**
 * @return list<array{class: class-string, doc: string, summary: string, link: string}>
 */
function publicApiTypes(): array
{
    return [
        [
            'class' => EnumEnhance::class,
            'doc' => 'docs/api/enum-enhance.md',
            'summary' => '枚举语义 trait',
            'link' => './enum-enhance.md',
        ],
        [
            'class' => EnhancedEnum::class,
            'doc' => 'docs/api/types.md',
            'summary' => '可选类型契约',
            'link' => './types.md',
        ],
        [
            'class' => EnumI18n::class,
            'doc' => 'docs/api/enum-i18n.md',
            'summary' => '多语言描述服务',
            'link' => './enum-i18n.md',
        ],
        [
            'class' => EnumLabel::class,
            'doc' => 'docs/api/enum-i18n.md',
            'summary' => '静态门面',
            'link' => './enum-i18n.md',
        ],
        [
            'class' => EnumService::class,
            'doc' => 'docs/api/index.md',
            'summary' => 'ThinkPHP 服务',
            'link' => '',
        ],
        [
            'class' => HttpStatusCode::class,
            'doc' => 'docs/api/types.md',
            'summary' => 'HTTP 状态码枚举',
            'link' => './types.md',
        ],
        [
            'class' => ResolveMode::class,
            'doc' => 'docs/api/types.md',
            'summary' => '解析模式枚举',
            'link' => './types.md',
        ],
        [
            'class' => DuplicateValueException::class,
            'doc' => 'docs/api/types.md',
            'summary' => '重复值异常',
            'link' => './types.md',
        ],
    ];
}
