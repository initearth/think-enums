<?php

declare(strict_types=1);

use Initearth\ThinkEnums\tests\fixtures\Other\TestIntEnum as OtherTestIntEnum;

return [
    'TestIntEnum' => [
        'ADMIN' => '管理员',
        'MODERATOR' => '主持人',
        'SUBSCRIBER' => '订阅用户',
    ],
    'TestStringEnum' => [
        'ACTIVE' => '激活',
        'INACTIVE' => '停用',
    ],
    'DuplicateValueEnum' => [
        'FIRST' => '语言包第一',
        'SECOND' => '语言包第二',
    ],
    OtherTestIntEnum::class => [
        'ADMIN' => '其他管理员',
    ],
];
