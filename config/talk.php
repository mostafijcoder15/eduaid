<?php

return [
    'user' => [
        'model' => 'App\User',
    ],
    'broadcast' => [
        'enable' => false,
        'app_name' => 'eduaid',
        'pusher' => [
            'app_id' => '577875',
            'app_key' => 'c590aee7f35339cb6924',
            'app_secret' => '8c3b4cf576d5fb9fe298',
            'options' => [
                'cluster' => 'ap2',
                'encrypted' => true
            ]
        ],
    ],
];
