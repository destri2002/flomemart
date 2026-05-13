<?php

return [
    'description' => '通过Midtrans使用信用卡、借记卡、网上银行、UPI和钱包安全支付',
    'title' => 'Midtrans',

    'redirect' => [
        'click-if-not-redirected' => '点击此处继续',
        'please-wait' => '请稍候，我们正在将您重定向到支付网关...',
        'redirect-message' => '如果您没有自动重定向，请点击下面的按钮。',
        'redirecting' => '正在重定向到Midtrans...',
        'redirecting-to-payment' => '正在重定向到Midtrans支付',
        'secure-payment' => '安全支付网关',
    ],

    'response' => [
        'cart-not-found' => '未找到购物车。请重试。',
        'cart-processed' => '支付已处理。',
        'invalid-transaction' => '无效交易。请重试。',
        'payment-cancelled' => '支付已取消。您可以重试。',
        'payment-failed' => '支付失败。请重试。',
        'payment-pending' => '待处理付款',
        'payment-success' => '支付成功完成！',
        'provide-credentials' => '请在管理面板中配置Midtrans商户密钥和Client Key。',
        'transaction-status-failed' => '无效交易。请重试。',
    ],
];
