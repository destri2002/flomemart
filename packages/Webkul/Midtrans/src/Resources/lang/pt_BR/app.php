<?php

return [
    'description' => 'Pague com segurança usando cartão de crédito, cartão de débito, internet banking, UPI e carteiras via Midtrans',
    'title' => 'Midtrans',

    'redirect' => [
        'click-if-not-redirected' => 'Clique aqui para continuar',
        'please-wait' => 'Por favor, aguarde enquanto redirecionamos você para o gateway de pagamento...',
        'redirect-message' => 'Se você não for redirecionado automaticamente, clique no botão abaixo.',
        'redirecting' => 'Redirecionando para Midtrans...',
        'redirecting-to-payment' => 'Redirecionando para pagamento Midtrans',
        'secure-payment' => 'Gateway de pagamento seguro',
    ],

    'response' => [
        'cart-not-found' => 'Carrinho não encontrado. Por favor, tente novamente.',
        'cart-processed' => 'O pagamento já foi processado.',
        'invalid-transaction' => 'Transação inválida. Por favor, tente novamente.',
        'payment-cancelled' => 'O pagamento foi cancelado. Você pode tentar novamente.',
        'payment-failed' => 'Pagamento falhou. Por favor, tente novamente.',
        'payment-pending' => 'Pagamento Pendente',
        'payment-success' => 'Pagamento concluído com sucesso!',
        'provide-credentials' => 'Por favor, configure a chave de comerciante e ID do Cliente do Midtrans no painel de administração.',
        'transaction-status-failed' => 'Transação inválida. Por favor, tente novamente.',
    ],
];
