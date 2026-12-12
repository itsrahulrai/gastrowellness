<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShiprocketService
{
    protected string $baseUrl;
    protected ?string $email;
    protected ?string $password;
    protected string $pickupLocation;
    protected ?string $lastAuthError = null;

    public function __construct()
    {
        $this->baseUrl        = rtrim(config('services.shiprocket.base_url') ?: env('SHIPROCKET_BASE_URL', 'https://apiv2.shiprocket.in/v1/external'), '/');
        $this->email          = config('services.shiprocket.email') ?: env('SHIPROCKET_EMAIL') ?: (function_exists('setting') ? setting('shiprocket_email') : null);
        $this->password       = config('services.shiprocket.password') ?: env('SHIPROCKET_PASSWORD') ?: (function_exists('setting') ? setting('shiprocket_password') : null);
        $this->pickupLocation = config('services.shiprocket.pickup_location') ?: env('SHIPROCKET_PICKUP_LOCATION') ?: (function_exists('setting') ? setting('shiprocket_pickup_location') : null) ?: 'Home';
    }

    public function getLastAuthError(): ?string
    {
        return $this->lastAuthError;
    }

    /**
     * Get or generate a valid Shiprocket Bearer authentication token.
     * Caches token for 9 days (Shiprocket tokens expire after 10 days).
     */
    public function getToken(bool $forceRefresh = false): ?string
    {
        if ($forceRefresh) {
            Cache::forget('shiprocket_token');
        } else {
            $cached = Cache::get('shiprocket_token');
            if (!empty($cached) && is_string($cached)) {
                return $cached;
            }
        }

        if (empty($this->email) || empty($this->password)) {
            $this->lastAuthError = 'Shiprocket credentials missing. Please set SHIPROCKET_EMAIL and SHIPROCKET_PASSWORD in .env. If on production, run "php artisan config:clear".';
            Log::warning($this->lastAuthError);
            return null;
        }

        try {
            $response = Http::timeout(20)->post("{$this->baseUrl}/auth/login", [
                'email'    => trim($this->email),
                'password' => trim($this->password),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['token'] ?? null;
                if ($token) {
                    Cache::put('shiprocket_token', $token, now()->addDays(9));
                    $this->lastAuthError = null;
                    return $token;
                }
            }

            $errMsg = $response->json('message') ?: $response->body();
            $this->lastAuthError = "Shiprocket authentication failed ({$response->status()}): {$errMsg}";
            Log::error($this->lastAuthError);
            Cache::forget('shiprocket_token');
            return null;
        } catch (\Throwable $e) {
            $this->lastAuthError = 'Shiprocket connection exception: ' . $e->getMessage();
            Log::error($this->lastAuthError);
            Cache::forget('shiprocket_token');
            return null;
        }
    }

    /**
     * Test authentication and return diagnostic details.
     */
    public function testConnection(): array
    {
        $token = $this->getToken(true);
        if ($token) {
            return [
                'success'         => true,
                'email'           => $this->email,
                'base_url'        => $this->baseUrl,
                'pickup_location' => $this->pickupLocation,
                'message'         => 'Shiprocket authentication successful.',
                'token_preview'   => substr($token, 0, 16) . '...' . substr($token, -8),
            ];
        }

        return [
            'success'         => false,
            'email'           => $this->email,
            'base_url'        => $this->baseUrl,
            'pickup_location' => $this->pickupLocation,
            'message'         => $this->getLastAuthError() ?: 'Shiprocket authentication failed.',
        ];
    }

    /**
     * Helper for authenticated HTTP requests.
     */
    protected function client()
    {
        $token = $this->getToken();
        if (!$token) {
            // Attempt once with forced refresh
            $token = $this->getToken(true);
        }

        return Http::timeout(25)
            ->withToken($token)
            ->acceptJson();
    }

    /**
     * Check courier serviceability for a delivery pincode.
     */
    public function checkServiceability(string $deliveryPincode, float $weightKg = 0.5, bool $isCod = false, ?string $pickupPincode = null): array
    {
        try {
            $params = [
                'delivery_postcode' => preg_replace('/[^0-9]/', '', $deliveryPincode),
                'weight'            => $weightKg,
                'cod'               => $isCod ? 1 : 0,
            ];

            if ($pickupPincode) {
                $params['pickup_postcode'] = preg_replace('/[^0-9]/', '', $pickupPincode);
            }

            $response = $this->client()->get("{$this->baseUrl}/courier/serviceability", $params);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json('data'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Unable to fetch serviceability.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Create an Adhoc Order in Shiprocket from a Laravel Order.
     */
    public function createOrder(Order $order): array
    {
        $token = $this->getToken();
        if (!$token) {
            $token = $this->getToken(true);
        }

        if (!$token) {
            return [
                'success' => false,
                'message' => $this->getLastAuthError() ?: 'Shiprocket authentication failed. Please verify SHIPROCKET_EMAIL and SHIPROCKET_PASSWORD in .env',
            ];
        }

        $order->loadMissing(['items.product', 'user']);

        // Prepare items array
        $orderItems = [];
        $totalWeight = 0;

        foreach ($order->items as $item) {
            $product = $item->product;
            $qty = max(1, (int) $item->quantity);
            $weight = ($product && $product->weight) ? (float) $product->weight : 0.25;
            $totalWeight += ($weight * $qty);

            $orderItems[] = [
                'name'          => $product ? $product->name : 'Ayurvedic Medicine',
                'sku'           => $product ? ($product->sku ?: 'SKU-' . $product->id) : 'SKU-' . $item->id,
                'units'         => $qty,
                'selling_price' => (float) $item->price,
                'discount'      => 0,
                'tax'           => 0,
                'hsn'           => 3004, // Ayurvedic medicinal preparations HSN
            ];
        }

        if (empty($orderItems)) {
            return [
                'success' => false,
                'message' => 'Cannot push order with no items.',
            ];
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $order->shipping_phone);
        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, -10);
        }

        $payload = [
            'order_id'              => $order->order_number,
            'order_date'            => $order->created_at ? $order->created_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i'),
            'pickup_location'       => $this->pickupLocation,
            'channel_id'            => '',
            'comment'               => $order->notes ?? 'GastroWellness Ayurvedic Medicine Order',
            'billing_customer_name' => $order->shipping_name,
            'billing_last_name'     => '',
            'billing_address'       => $order->shipping_address_line1,
            'billing_address_2'     => $order->shipping_address_line2 ?? '',
            'billing_city'          => $order->shipping_city,
            'billing_pincode'       => (int) preg_replace('/[^0-9]/', '', $order->shipping_pincode),
            'billing_state'         => $order->shipping_state,
            'billing_country'       => 'India',
            'billing_email'         => $order->user ? $order->user->email : 'care@gastrowellness.com',
            'billing_phone'         => $cleanPhone,
            'shipping_is_billing'   => true,
            'order_items'           => $orderItems,
            'payment_method'        => ($order->payment_method === 'cod') ? 'COD' : 'Prepaid',
            'shipping_charges'      => (float) $order->shipping_charge,
            'giftwrap_charges'      => 0,
            'transaction_charges'   => 0,
            'total_discount'        => (float) $order->discount_amount,
            'sub_total'             => (float) $order->total,
            'length'                => 15,
            'breadth'               => 12,
            'height'                => 10,
            'weight'                => max(0.2, round($totalWeight, 2)),
        ];

        try {
            $response = $this->client()->post("{$this->baseUrl}/orders/create/adhoc", $payload);

            if ($response->successful()) {
                $data = $response->json();

                $order->update([
                    'shiprocket_order_id'    => $data['order_id'] ?? null,
                    'shiprocket_shipment_id' => $data['shipment_id'] ?? null,
                    'shiprocket_status'      => $data['status'] ?? 'NEW',
                    'shiprocket_response'    => $data,
                ]);

                return [
                    'success'     => true,
                    'order_id'    => $data['order_id'] ?? null,
                    'shipment_id' => $data['shipment_id'] ?? null,
                    'message'     => 'Shiprocket order created successfully.',
                    'data'        => $data,
                ];
            }

            Log::error('Shiprocket Create Order Failed: ' . $response->body());
            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Failed to create order on Shiprocket: ' . $response->body(),
                'errors'  => $response->json('errors') ?? null,
            ];
        } catch (\Throwable $e) {
            Log::error('Shiprocket Create Order Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate AWB & Courier assignment for a shipment.
     */
    public function generateAwb(Order $order, ?int $courierId = null): array
    {
        if (empty($order->shiprocket_shipment_id)) {
            // If order not yet created on Shiprocket, create it first
            $createRes = $this->createOrder($order);
            if (!$createRes['success']) {
                return $createRes;
            }
            $order->refresh();
        }

        $payload = [
            'shipment_id' => (int) $order->shiprocket_shipment_id,
        ];
        if ($courierId) {
            $payload['courier_id'] = $courierId;
        }

        try {
            $response = $this->client()->post("{$this->baseUrl}/courier/assign/awb", $payload);

            if ($response->successful()) {
                $raw = $response->json();
                $data = $raw['response']['data'] ?? $raw;
                $awb = $data['awb_code'] ?? null;
                $courier = $data['courier_name'] ?? null;

                if (!empty($awb)) {
                    $order->update([
                        'tracking_number'         => $awb,
                        'shiprocket_awb'          => $awb,
                        'shipping_partner'        => $courier ?: $order->shipping_partner,
                        'shiprocket_courier_name' => $courier,
                        'status'                  => ($order->status === 'pending' || $order->status === 'confirmed') ? 'processing' : $order->status,
                    ]);

                    return [
                        'success'      => true,
                        'awb_code'     => $awb,
                        'courier_name' => $courier,
                        'message'      => 'AWB assigned successfully: ' . $awb . ' (' . ($courier ?? 'Courier') . ')',
                        'data'         => $data,
                    ];
                }

                $errorMessage = $data['awb_assign_error'] ?? ($raw['message'] ?? 'Unable to assign courier AWB.');
                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'data'    => $raw,
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Failed to assign AWB.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Request Courier Pickup for a shipment.
     */
    public function requestPickup(Order $order): array
    {
        if (empty($order->shiprocket_shipment_id)) {
            return ['success' => false, 'message' => 'Shipment ID not found.'];
        }

        try {
            $response = $this->client()->post("{$this->baseUrl}/courier/generate/pickup", [
                'shipment_id' => [$order->shiprocket_shipment_id],
            ]);

            if ($response->successful()) {
                $order->update([
                    'status' => 'shipped',
                ]);

                return [
                    'success' => true,
                    'message' => 'Pickup scheduled successfully.',
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Failed to schedule pickup.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Track an order by its AWB tracking number.
     */
    public function trackByAwb(string $awbCode): array
    {
        try {
            $cleanAwb = urlencode(trim($awbCode));
            $response = $this->client()->get("{$this->baseUrl}/courier/track/awb/{$cleanAwb}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Tracking info unavailable.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}

