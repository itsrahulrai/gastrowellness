<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Razorpay\Api\Api;

class PaymentService
{
    private Api $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        );
    }

    public function createRazorpayOrder(Order $order): array
    {
        $rpOrder = $this->razorpay->order->create([
            'amount'   => (int) ($order->total * 100), // paise
            'currency' => 'INR',
            'receipt'  => $order->order_number,
        ]);

        Payment::create([
            'order_id'           => $order->id,
            'user_id'            => $order->user_id,
            'razorpay_order_id'  => $rpOrder->id,
            'method'             => 'razorpay',
            'status'             => 'pending',
            'amount'             => $order->total,
        ]);

        return [
            'razorpay_order_id' => $rpOrder->id,
            'amount'            => $rpOrder->amount,
            'currency'          => $rpOrder->currency,
            'key_id'            => config('services.razorpay.key_id'),
        ];
    }

    public function verifyAndCapture(array $data): bool
    {
        try {
            $this->razorpay->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature'  => $data['razorpay_signature'],
            ]);

            $payment = Payment::where('razorpay_order_id', $data['razorpay_order_id'])->firstOrFail();
            $payment->update([
                'payment_id'          => $data['razorpay_payment_id'],
                'razorpay_signature'  => $data['razorpay_signature'],
                'status'              => 'paid',
                'paid_at'             => now(),
            ]);

            $payment->order->update(['payment_status' => 'paid', 'status' => 'confirmed']);
            event(new \App\Events\OrderPlaced($payment->order));

            return true;
        } catch (\Exception $e) {
            logger()->error('Razorpay verification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function initiateRefund(Order $order): void
    {
        $payment = $order->payment;
        if (!$payment || $payment->status !== 'paid') return;

        $refund = $this->razorpay->payment->fetch($payment->payment_id)->refund([
            'amount' => (int) ($order->total * 100),
        ]);

        $payment->update([
            'refund_id'     => $refund->id,
            'refund_amount' => $order->total,
            'status'        => 'refunded',
        ]);

        $order->update(['payment_status' => 'refunded']);
    }

    /**
     * Handle incoming webhook requests from Razorpay.
     */
    public function handleWebhook(string $rawPayload, ?string $signature): array
    {
        $webhookSecret = config('services.razorpay.webhook_secret');

        // Verify webhook signature if a webhook secret is configured
        if (!empty($webhookSecret)) {
            if (empty($signature)) {
                logger()->error('Razorpay Webhook: Missing X-Razorpay-Signature header.');
                return ['success' => false, 'status' => 400, 'message' => 'Missing X-Razorpay-Signature header'];
            }

            try {
                $this->razorpay->utility->verifyWebhookSignature($rawPayload, $signature, $webhookSecret);
            } catch (\Exception $e) {
                logger()->error('Razorpay Webhook: Signature verification failed: ' . $e->getMessage());
                return ['success' => false, 'status' => 400, 'message' => 'Invalid webhook signature'];
            }
        }

        $data = json_decode($rawPayload, true);
        if (!$data || !isset($data['event'])) {
            logger()->warning('Razorpay Webhook: Invalid or empty JSON payload.');
            return ['success' => false, 'status' => 400, 'message' => 'Invalid payload'];
        }

        $event = $data['event'];
        logger()->info("Razorpay Webhook: Received event [{$event}]");

        try {
            switch ($event) {
                case 'payment.captured':
                case 'order.paid':
                    $this->handlePaymentCaptured($data);
                    break;

                case 'payment.failed':
                    $this->handlePaymentFailed($data);
                    break;

                case 'refund.processed':
                case 'refund.created':
                    $this->handleRefundProcessed($data);
                    break;

                default:
                    logger()->info("Razorpay Webhook: Unhandled event [{$event}] acknowledged.");
                    break;
            }

            return ['success' => true, 'status' => 200, 'message' => 'Webhook processed successfully'];
        } catch (\Exception $e) {
            logger()->error("Razorpay Webhook: Exception handling event [{$event}]: " . $e->getMessage());
            return ['success' => false, 'status' => 500, 'message' => 'Server error processing webhook'];
        }
    }

    /**
     * Handle payment.captured or order.paid webhook events.
     */
    protected function handlePaymentCaptured(array $data): void
    {
        $paymentEntity = $data['payload']['payment']['entity'] ?? null;
        $orderEntity   = $data['payload']['order']['entity'] ?? null;

        $razorpayOrderId = $paymentEntity['order_id'] ?? ($orderEntity['id'] ?? null);
        $razorpayPaymentId = $paymentEntity['id'] ?? null;

        if (!$razorpayOrderId) {
            logger()->warning('Razorpay Webhook: No order_id present in payment payload.');
            return;
        }

        $payment = Payment::where('razorpay_order_id', $razorpayOrderId)->first();

        if (!$payment) {
            logger()->warning("Razorpay Webhook: Payment record not found for razorpay_order_id: {$razorpayOrderId}");
            return;
        }

        // Idempotent: If already marked as paid, skip duplicate event triggers
        if ($payment->status === 'paid') {
            logger()->info("Razorpay Webhook: Payment ID {$payment->id} (Order {$payment->order_id}) is already marked as paid.");
            return;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($payment, $razorpayPaymentId, $data) {
            $payment->update([
                'payment_id'       => $razorpayPaymentId ?? $payment->payment_id,
                'status'           => 'paid',
                'paid_at'          => now(),
                'gateway_response' => $data,
            ]);

            if ($payment->order) {
                $order = $payment->order;
                $order->update([
                    'payment_status' => 'paid',
                    'status'         => $order->status === 'pending' ? 'confirmed' : $order->status,
                ]);

                event(new \App\Events\OrderPlaced($order));
            }
        });

        logger()->info("Razorpay Webhook: Payment and Order marked as paid for razorpay_order_id: {$razorpayOrderId}");
    }

    /**
     * Handle payment.failed webhook event.
     */
    protected function handlePaymentFailed(array $data): void
    {
        $paymentEntity = $data['payload']['payment']['entity'] ?? null;
        $razorpayOrderId = $paymentEntity['order_id'] ?? null;

        if (!$razorpayOrderId) {
            return;
        }

        $payment = Payment::where('razorpay_order_id', $razorpayOrderId)->first();

        if ($payment && $payment->status !== 'paid') {
            $payment->update([
                'status'           => 'failed',
                'gateway_response' => $data,
            ]);

            if ($payment->order && $payment->order->payment_status !== 'paid') {
                $payment->order->update(['payment_status' => 'failed']);
            }

            logger()->info("Razorpay Webhook: Payment marked as failed for razorpay_order_id: {$razorpayOrderId}");
        }
    }

    /**
     * Handle refund.processed or refund.created webhook events.
     */
    protected function handleRefundProcessed(array $data): void
    {
        $refundEntity = $data['payload']['refund']['entity'] ?? null;
        if (!$refundEntity) {
            return;
        }

        $paymentId = $refundEntity['payment_id'] ?? null;
        if (!$paymentId) {
            return;
        }

        $payment = Payment::where('payment_id', $paymentId)->first();

        if ($payment) {
            $refundAmount = isset($refundEntity['amount']) ? ($refundEntity['amount'] / 100) : $payment->refund_amount;

            $payment->update([
                'status'           => 'refunded',
                'refund_id'        => $refundEntity['id'] ?? $payment->refund_id,
                'refund_amount'    => $refundAmount,
                'gateway_response' => $data,
            ]);

            if ($payment->order) {
                $order = $payment->order;
                $order->update([
                    'payment_status' => 'refunded',
                    'status'         => in_array($order->status, ['cancelled', 'returned']) ? $order->status : 'refunded',
                ]);
            }

            logger()->info("Razorpay Webhook: Payment and Order marked as refunded for payment_id: {$paymentId}");
        }
    }
}
