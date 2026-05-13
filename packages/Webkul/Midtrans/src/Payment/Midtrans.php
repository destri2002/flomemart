<?php

namespace Webkul\Midtrans\Payment;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Webkul\Checkout\Facades\Cart;
use Webkul\Payment\Payment\Payment;

class Midtrans extends Payment
{
    /**
     * Payment method code.
     *
     * @var string
     */
    protected $code = 'midtrans';

    /**
     * Get redirect URL for Midtrans payment.
     */
    public function getRedirectUrl()
    {
        return route('midtrans.redirect');
    }

    /**
     * Check if payment method is available.
     */
    public function isAvailable()
    {
        return parent::isAvailable() && $this->hasValidCredentials();
    }

    /**
     * Get payment method title.
     */
    public function getTitle()
    {
        return $this->getConfigData('title') ?? trans('midtrans::app.title');
    }

    /**
     * Get payment method description.
     */
    public function getDescription()
    {
        return $this->getConfigData('description') ?? trans('midtrans::app.description');
    }

    /**
     * Check if sandbox mode is enabled.
     */
    public function isSandbox()
    {
        return (bool) $this->getConfigData('sandbox');
    }

    /**
     * Get Midtrans server key.
     */
    public function getServerKey()
    {
        return $this->isSandbox()
            ? $this->getConfigData('test_server_key')
            : $this->getConfigData('server_key');
    }

    /**
     * Get Midtrans client key.
     */
    public function getClientKey()
    {
        return $this->isSandbox()
            ? $this->getConfigData('test_client_key')
            : $this->getConfigData('client_key');
    }

    /**
     * Validate merchant credentials.
     */
    public function hasValidCredentials()
    {
        return $this->getServerKey() && $this->getClientKey();
    }

    /**
     * Create a Midtrans Snap transaction.
     */
    public function createSnapTransaction($cart = null): array
    {
        if (! $cart) {
            $cart = Cart::getCart();
        }

        $orderId = $this->generateOrderId($cart->id);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $this->formatAmount($cart->base_grand_total),
            ],
            'item_details' => $this->buildItemDetails($cart),
            'customer_details' => $this->buildCustomerDetails($cart),
            'callbacks' => [
                'finish' => route('midtrans.finish'),
            ],
        ];

        $response = $this->midtransRequest()->post($this->getSnapUrl(), $payload);

        if (! $response->successful()) {
            throw new \RuntimeException($response->body() ?: 'Midtrans request failed.');
        }

        $data = $response->json();

        if (empty($data['redirect_url'])) {
            throw new \RuntimeException('Midtrans redirect URL missing.');
        }

        return [
            'order_id' => $orderId,
            'redirect_url' => $data['redirect_url'],
            'token' => $data['token'] ?? null,
        ];
    }

    /**
     * Fetch Midtrans transaction status.
     */
    public function getTransactionStatus(string $orderId): array
    {
        $response = $this->midtransRequest()->get($this->getStatusUrl($orderId));

        if (! $response->successful()) {
            throw new \RuntimeException($response->body() ?: 'Midtrans status request failed.');
        }

        return $response->json();
    }

    /**
     * Determine whether a transaction is successful.
     */
    public function isPaymentSuccessful(string $transactionStatus, ?string $fraudStatus = null): bool
    {
        if (
            $transactionStatus === 'capture'
            && $fraudStatus
            && $fraudStatus !== 'accept'
        ) {
            return false;
        }

        return in_array($transactionStatus, ['capture', 'settlement'], true);
    }

    /**
     * Extract cart ID from the Midtrans order id.
     */
    public function extractCartId(string $orderId): ?int
    {
        if (! preg_match('/^CART-(\d+)-/', $orderId, $matches)) {
            return null;
        }

        return (int) $matches[1];
    }

    /**
     * Generate a Midtrans order id.
     */
    public function generateOrderId(int $cartId): string
    {
        return sprintf('CART-%d-%s', $cartId, now()->format('YmdHis'));
    }

    /**
     * Build customer details payload.
     */
    protected function buildCustomerDetails($cart): array
    {
        $billingAddress = $cart->billing_address;

        return [
            'first_name' => $billingAddress->first_name ?? $cart->customer_first_name ?? '',
            'last_name' => $billingAddress->last_name ?? $cart->customer_last_name ?? '',
            'email' => $billingAddress->email ?? $cart->customer_email ?? '',
            'phone' => $billingAddress->phone ?? '',
        ];
    }

    /**
     * Build item details payload.
     */
    protected function buildItemDetails($cart): array
    {
        $items = [];

        foreach ($cart->items as $item) {
            $items[] = [
                'id' => (string) $item->id,
                'price' => $this->formatAmount($item->base_price),
                'quantity' => (int) $item->quantity,
                'name' => Str::limit($item->product->name, 50, ''),
            ];
        }

        if ($cart->base_shipping_amount > 0) {
            $items[] = [
                'id' => 'shipping',
                'price' => $this->formatAmount($cart->base_shipping_amount),
                'quantity' => 1,
                'name' => 'Shipping',
            ];
        }

        if ($cart->base_tax_total > 0) {
            $items[] = [
                'id' => 'tax',
                'price' => $this->formatAmount($cart->base_tax_total),
                'quantity' => 1,
                'name' => 'Tax',
            ];
        }

        return $items;
    }

    /**
     * Format amounts for Midtrans.
     */
    protected function formatAmount($amount): int
    {
        return (int) round($amount);
    }

    /**
     * Prepare Midtrans HTTP client.
     */
    protected function midtransRequest(): PendingRequest
    {
        return Http::withBasicAuth($this->getServerKey(), '')
            ->acceptJson()
            ->asJson();
    }

    /**
     * Get Snap API URL.
     */
    protected function getSnapUrl(): string
    {
        return $this->isSandbox()
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';
    }

    /**
     * Get transaction status URL.
     */
    protected function getStatusUrl(string $orderId): string
    {
        $baseUrl = $this->isSandbox()
            ? 'https://api.sandbox.midtrans.com'
            : 'https://api.midtrans.com';

        return $baseUrl.'/v2/'.$orderId.'/status';
    }
}
