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
        'server_key' => null,
        'client_key' => null,
        'test_server_key' => null,
        'test_client_key' => null,
        'sort' => 6,
    ],
];
