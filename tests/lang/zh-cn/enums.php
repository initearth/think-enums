<?php

declare(strict_types=1);

use Initearth\ThinkEnums\tests\fixtures\ArrayTranslationEnum;
use Initearth\ThinkEnums\tests\fixtures\NoContainerEnum;
use Initearth\ThinkEnums\tests\fixtures\RealLangIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TestStringEnum;

return [
    'enums' => [
        TestStringEnum::class . '.s:' . TestStringEnum::ACTIVE->value   => '激活',
        TestStringEnum::class . '.s:' . TestStringEnum::INACTIVE->value => '停用',
        RealLangIntEnum::class . '.i:1'                                 => '启用',
        NoContainerEnum::class . '.s:active'                           => '容器内翻译',
        ArrayTranslationEnum::class . '.s:active'                      => ['label' => '启用'],
    ],
];
