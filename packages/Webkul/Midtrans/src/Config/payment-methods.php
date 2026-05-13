<?php

use Webkul\Midtrans\Payment\Midtrans;

return [
    'midtrans' => [
        'class' => Midtrans::class,
        'code' => 'midtrans',
        'title' => 'Midtrans',
        'description' => 'Midtrans',
        'active' => true,
        'sandbox' => true,
        'server_key' => 'SERVER_KEY',
        'client_key' => 'CLIENT_KEY',
        'test_server_key' => 'TEST_SERVER_KEY',
        'test_client_key' => 'TEST_CLIENT_KEY',
        'sort' => 6,
    ],
];
