<?php

return [
    'description' => 'Paga in sicurezza utilizzando carta di credito, carta di debito, online banking, UPI e portafogli tramite Midtrans',
    'title' => 'Midtrans',

    'redirect' => [
        'click-if-not-redirected' => 'Clicca qui per continuare',
        'please-wait' => 'Attendere mentre ti reindirizziamo al gateway di pagamento...',
        'redirect-message' => 'Se non vieni reindirizzato automaticamente, fai clic sul pulsante qui sotto.',
        'redirecting' => 'Reindirizzamento a Midtrans...',
        'redirecting-to-payment' => 'Reindirizzamento al pagamento Midtrans',
        'secure-payment' => 'Gateway di pagamento sicuro',
    ],

    'response' => [
        'cart-not-found' => 'Carrello non trovato. Per favore riprova.',
        'cart-processed' => 'Il pagamento è già stato elaborato.',
        'invalid-transaction' => 'Transazione non valida. Per favore riprova.',
        'payment-cancelled' => 'Il pagamento è stato annullato. Puoi riprovare.',
        'payment-failed' => 'Pagamento fallito. Per favore riprova.',
        'payment-pending' => 'Pagamento in Sospeso',
        'payment-success' => 'Pagamento completato con successo!',
        'provide-credentials' => 'Si prega di configurare la chiave commerciante e ID Cliente di Midtrans nel pannello di amministrazione.',
        'transaction-status-failed' => 'Transazione non valida. Per favore riprova.',
    ],
];
