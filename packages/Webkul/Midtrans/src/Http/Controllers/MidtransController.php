<?php

namespace Webkul\Midtrans\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\Midtrans\Payment\Midtrans;
use Webkul\Sales\Repositories\InvoiceRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\OrderTransactionRepository;
use Webkul\Sales\Transformers\OrderResource;
use Webkul\Shop\Http\Controllers\Controller;

class MidtransController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected CartRepository $cartRepository,
        protected OrderRepository $orderRepository,
        protected OrderTransactionRepository $orderTransactionRepository,
        protected InvoiceRepository $invoiceRepository,
        protected Midtrans $midtrans,
    ) {}

    /**
     * Redirect to Midtrans payment page.
     */
    public function redirect(): RedirectResponse
    {
        if (! $this->midtrans->hasValidCredentials()) {
            session()->flash('error', trans('midtrans::app.response.provide-credentials'));

            return redirect()->route('shop.checkout.cart.index');
        }

        $cart = Cart::getCart();

        if (! $cart) {
            session()->flash('error', trans('midtrans::app.response.cart-not-found'));

            return redirect()->route('shop.checkout.cart.index');
        }

        try {
            $transaction = $this->midtrans->createSnapTransaction($cart);

            session()->put('midtrans_order_id', $transaction['order_id']);

            return redirect($transaction['redirect_url']);
        } catch (\Throwable $e) {
            report($e);

            session()->flash('error', trans('midtrans::app.response.invalid-transaction'));

            return redirect()->route('shop.checkout.cart.index');
        }
    }

    /**
     * Handle Midtrans finish callback.
     */
    public function finish(): RedirectResponse
    {
        $orderId = request()->get('order_id') ?? session()->pull('midtrans_order_id');

        if (! $orderId) {
            session()->flash('error', trans('midtrans::app.response.invalid-transaction'));

            return redirect()->route('shop.checkout.cart.index');
        }

        try {
            $status = $this->midtrans->getTransactionStatus($orderId);
        } catch (\Throwable $e) {
            report($e);

            session()->flash('error', trans('midtrans::app.response.transaction-status-failed'));

            return redirect()->route('shop.checkout.cart.index');
        }

        $transactionStatus = $status['transaction_status'] ?? null;
        $fraudStatus = $status['fraud_status'] ?? null;

        if (! $transactionStatus) {
            session()->flash('error', trans('midtrans::app.response.invalid-transaction'));

            return redirect()->route('shop.checkout.cart.index');
        }

        if ($transactionStatus === 'pending') {
            session()->flash('info', trans('midtrans::app.response.payment-pending'));

            return redirect()->route('shop.checkout.cart.index');
        }

        if (! $this->midtrans->isPaymentSuccessful($transactionStatus, $fraudStatus)) {
            session()->flash('error', trans('midtrans::app.response.payment-failed'));

            return redirect()->route('shop.checkout.cart.index');
        }

        $cartId = $this->midtrans->extractCartId($orderId);

        if (! $cartId) {
            session()->flash('error', trans('midtrans::app.response.invalid-transaction'));

            return redirect()->route('shop.checkout.cart.index');
        }

        $cart = $this->cartRepository->find($cartId);

        if (! $cart || ! $cart->is_active) {
            session()->flash('error', trans('midtrans::app.response.cart-processed'));

            return redirect()->route('shop.checkout.cart.index');
        }

        Cart::setCart($cart);

        Cart::collectTotals();

        $data = (new OrderResource($cart))->jsonSerialize();

        $data['payment']['additional'] = [
            'midtrans_order_id' => $orderId,
            'midtrans_transaction_id' => $status['transaction_id'] ?? null,
            'midtrans_status' => $transactionStatus,
            'midtrans_fraud_status' => $fraudStatus,
        ];

        $order = $this->orderRepository->create($data);

        $this->orderRepository->update(['status' => 'processing'], $order->id);

        if ($order->canInvoice()) {
            $invoiceData = [
                'order_id' => $order->id,
            ];

            foreach ($order->items as $item) {
                $invoiceData['invoice']['items'][$item->id] = $item->qty_to_invoice;
            }

            $invoice = $this->invoiceRepository->create($invoiceData);

            $this->orderTransactionRepository->create([
                'transaction_id' => $status['transaction_id'] ?? $orderId,
                'status' => $transactionStatus,
                'type' => $order->payment->method,
                'payment_method' => $order->payment->method,
                'order_id' => $order->id,
                'invoice_id' => $invoice->id,
                'amount' => $order->base_grand_total,
                'data' => json_encode([
                    'midtrans_order_id' => $orderId,
                    'midtrans_transaction_id' => $status['transaction_id'] ?? null,
                    'midtrans_status' => $transactionStatus,
                    'midtrans_fraud_status' => $fraudStatus,
                ]),
            ]);
        }

        Cart::deActivateCart();

        session()->flash('order_id', $order->id);

        session()->flash('success', trans('midtrans::app.response.payment-success'));

        return redirect()->route('shop.checkout.onepage.success');
    }

    /**
     * Handle Midtrans payment cancellation.
     */
    public function cancel(): RedirectResponse
    {
        session()->flash('error', trans('midtrans::app.response.payment-cancelled'));

        return redirect()->route('shop.checkout.cart.index');
    }
}
