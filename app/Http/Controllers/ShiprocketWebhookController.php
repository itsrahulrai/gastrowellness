<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShiprocketWebhookController extends Controller
{
    /**
     * Handle incoming Shiprocket tracking webhooks.
     */
    public function handle(Request $request)
    {
        $configuredToken = env('SHIPROCKET_WEBHOOK_TOKEN');
        if (!empty($configuredToken)) {
            $headerToken = (string) ($request->header('x-api-key') ?? $request->header('X-Shiprocket-Token') ?? '');
            if (!hash_equals((string) $configuredToken, $headerToken)) {
                Log::warning('Shiprocket Webhook: Unauthorized token attempt from IP ' . $request->ip());
                return response()->json(['status' => 'unauthorized'], 401);
            }
        }

        Log::info('Shiprocket Webhook Payload: ', $request->all());

        $awb           = $request->input('awb') ?? $request->input('awb_code');
        $currentStatus = strtoupper(trim((string) ($request->input('current_status') ?? '')));
        $orderId       = $request->input('order_id');

        if (!$awb && !$orderId) {
            return response()->json(['status' => 'ignored', 'message' => 'No order or AWB identifier.'], 200);
        }

        $order = Order::where(function ($q) use ($awb, $orderId) {
            if ($awb) {
                $q->where('shiprocket_awb', $awb)->orWhere('tracking_number', $awb);
            }
            if ($orderId) {
                $q->orWhere('shiprocket_order_id', $orderId)->orWhere('order_number', $orderId);
            }
        })->first();

        if (!$order) {
            Log::warning("Shiprocket Webhook: Order not found for AWB: {$awb}, Order ID: {$orderId}");
            return response()->json(['status' => 'not_found'], 200);
        }

        // Map Shiprocket shipment statuses to our internal order statuses
        $statusMap = [
            'DELIVERED'        => 'delivered',
            'OUT FOR DELIVERY' => 'out_for_delivery',
            'IN TRANSIT'       => 'shipped',
            'PICKED UP'        => 'shipped',
            'SHIPPED'          => 'shipped',
            'RTO INITIATED'    => 'returned',
            'RTO DELIVERED'    => 'returned',
            'CANCELED'         => 'cancelled',
        ];

        $updateData = [
            'shiprocket_status' => $currentStatus,
        ];

        if (isset($statusMap[$currentStatus])) {
            $updateData['status'] = $statusMap[$currentStatus];
            if ($statusMap[$currentStatus] === 'delivered' && empty($order->delivered_at)) {
                $updateData['delivered_at'] = now();
            }
        }

        if ($request->filled('courier_name') && empty($order->shipping_partner)) {
            $updateData['shipping_partner']        = $request->input('courier_name');
            $updateData['shiprocket_courier_name'] = $request->input('courier_name');
        }

        $order->update($updateData);

        return response()->json(['status' => 'success'], 200);
    }
}

