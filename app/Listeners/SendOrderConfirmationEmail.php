<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\AdminNewOrderMail;
use App\Mail\OrderConfirmationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->load(['items.product', 'user', 'payment']);

        // 1. Send confirmation email to Customer
        if ($order->user && $order->user->email) {
            try {
                Mail::to($order->user->email)->send(new OrderConfirmationMail($order));
            } catch (\Throwable $e) {
                Log::error('Customer OrderConfirmation mail failed: ' . $e->getMessage(), [
                    'order_id' => $order->id,
                ]);
            }
        }

        // 2. Send notification email to Admin (gastrowellness1234@gmail.com)
        $adminEmail = config('mail.admin_address') ?: (function_exists('setting') ? setting('site_email') : null) ?: 'gastrowellness1234@gmail.com';
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new AdminNewOrderMail($order));
            } catch (\Throwable $e) {
                Log::error('Admin NewOrder notification mail failed: ' . $e->getMessage(), [
                    'order_id'    => $order->id,
                    'admin_email' => $adminEmail,
                ]);
            }
        }
    }

    public function failed(OrderPlaced $event, \Throwable $exception): void
    {
        \Log::error('OrderConfirmation mail failed: ' . $exception->getMessage(), [
            'order_id' => $event->order->id,
        ]);
    }
}
