<?php

declare(strict_types=1);

use Initearth\ThinkEnums\tests\fixtures\RealLangIntEnum;
use Initearth\ThinkEnums\tests\fixtures\TestStringEnum;

return [
    'custom' => [
        TestStringEnum::class . '.s:' . TestStringEnum::ACTIVE->value => '已启用',
        RealLangIntEnum::class . '.i:1'                               => '自定义启用',
    ],
];
