<?php
return [
    'Authentication' => [
        'guards' => [
            'Authentication.SessionGuard' => [],
            'Authentication.FormGuard' => [
                'fields' => [
                    'username' => 'email',
                    'password' => 'password',
                ],
                'loginUrl' => '/users/login',
            ],
        ],
        'identifiers' => [
            'Authentication.Password' => [
                'fields' => [
                    'username' => 'email',
                    'password' => 'password',
                ],
            ],
        ],
    ],
];
