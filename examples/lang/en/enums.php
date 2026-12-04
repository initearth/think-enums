<?php

declare(strict_types=1);

use app\enum\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => 'Administrator',
        'MODERATOR'   => 'Moderator',
        'SUBSCRIBER'  => 'Subscriber',
    ],
];
