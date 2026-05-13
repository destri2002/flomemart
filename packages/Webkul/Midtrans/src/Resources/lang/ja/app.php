<?php

return [
    'description' => 'Midtrans経由でクレジットカード、デビットカード、ネットバンキング、UPI、ウォレットを使用して安全にお支払いください',
    'title' => 'Midtrans',

    'redirect' => [
        'click-if-not-redirected' => '続行するにはここをクリックしてください',
        'please-wait' => '支払いゲートウェイにリダイレクトしていますので、お待ちください...',
        'redirect-message' => '自動的にリダイレクトされない場合は、下のボタンをクリックしてください。',
        'redirecting' => 'Midtransにリダイレクトしています...',
        'redirecting-to-payment' => 'Midtrans支払いにリダイレクトしています',
        'secure-payment' => '安全な支払いゲートウェイ',
    ],

    'response' => [
        'cart-not-found' => 'カートが見つかりません。もう一度お試しください。',
        'cart-processed' => '支払いはすでに処理されています。',
        'invalid-transaction' => '無効なトランザクションです。もう一度お試しください。',
        'payment-cancelled' => '支払いがキャンセルされました。もう一度お試しいただけます。',
        'payment-failed' => '支払いに失敗しました。もう一度お試しください。',
        'payment-pending' => '保留中の支払い',
        'payment-success' => '支払いが正常に完了しました！',
        'provide-credentials' => '管理パネルでMidtransマーチャントキーとClient Keyを設定してください。',
        'transaction-status-failed' => '無効なトランザクションです。もう一度お試しください。',
    ],
];
