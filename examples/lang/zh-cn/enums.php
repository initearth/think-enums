<?php

declare(strict_types=1);

use app\enum\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR'   => '主持人',
        'SUBSCRIBER'  => '订阅用户',
    ],
];
