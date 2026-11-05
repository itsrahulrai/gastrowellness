<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackOrderController extends Controller
{
    /**
     * Display the Track Order search page.
     */
    public function index(Request $request)
    {
        $order = null;
        $recentOrders = collect();

        if (Auth::check()) {
            $recentOrders = Order::where('user_id', Auth::id())
                ->latest()
                ->take(5)
                ->get();
        }

        // If order_number is provided in query params (e.g. from SMS/WhatsApp link)
        if ($request->filled('order_number')) {
            $order = $this->findOrder($request->order_number, $request->phone);
            if (!$order) {
                session()->flash('error', 'No order found with the provided details. Please check and try again.');
            }
        }

        return view('frontend.order.track', compact('order', 'recentOrders'));
    }

    /**
     * Process order tracking lookup.
     */
    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
        ]);

        $order = $this->findOrder($request->order_number, $request->phone);

        if (!$order) {
            return back()->withInput()->with('error', 'Order not found. Please verify your Order ID and Registered Mobile Number.');
        }

        $recentOrders = collect();
        if (Auth::check()) {
            $recentOrders = Order::where('user_id', Auth::id())
                ->latest()
                ->take(5)
                ->get();
        }

        return view('frontend.order.track', compact('order', 'recentOrders'));
    }

    /**
     * Helper to find an order by order_number / tracking_number and optional phone.
     */
    protected function findOrder(string $orderNumber, ?string $phone = null): ?Order
    {
        $orderNumber = trim($orderNumber);

        $query = Order::with(['items.product.images', 'items.productVariant'])
            ->where(function ($q) use ($orderNumber) {
                $q->where('order_number', $orderNumber)
                  ->orWhere('tracking_number', $orderNumber)
                  ->orWhere('id', $orderNumber);
            });

        if (!empty($phone)) {
            $cleaned = preg_replace('/[^0-9]/', '', $phone);
            if (strlen($cleaned) >= 6) {
                $suffix = substr($cleaned, -10);
                $query->where(function ($q) use ($suffix) {
                    $q->where('shipping_phone', 'LIKE', '%' . $suffix)
                      ->orWhereHas('user', function ($uq) use ($suffix) {
                          $uq->where('phone', 'LIKE', '%' . $suffix);
                      });
                });
            }
        }

        return $query->first();
    }
}
