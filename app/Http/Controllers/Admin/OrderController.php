<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Services\ShiprocketService;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('payment')) $query->where('payment_status', $request->payment);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);

        $orders = $query->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function notifyCount()
    {
        $count = Order::whereIn('status', ['pending', 'confirmed'])->count();
        $latest = Order::whereIn('status', ['pending', 'confirmed'])->latest('id')->first(['id', 'order_number', 'shipping_name', 'total']);

        return response()->json([
            'count'         => $count,
            'latest_id'     => $latest?->id,
            'latest_number' => $latest?->order_number,
            'latest_name'   => $latest?->shipping_name,
            'latest_url'    => $latest ? route('admin.orders.show', $latest) : route('admin.orders.index'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.productVariant', 'payment', 'returnRequest']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status'          => 'required|in:pending,confirmed,processing,shipped,out_for_delivery,delivered,cancelled,returned,refunded',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $this->orderService->updateStatus($order, $request->status, $request->tracking_number);

        return back()
            ->with('success', 'Order status updated to ' . ucfirst($request->status))
            ->with('trigger_mail_queue', true);
    }

    public function invoice(Order $order)
    {
        $order->load(['user', 'items.product']);
        $pdf = Pdf::loadView('admin.orders.invoice', compact('order'))
            ->setPaper('a4', 'portrait');
        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }

    public function shiprocketCreate(Order $order, ShiprocketService $shiprocket)
    {
        $result = $shiprocket->createOrder($order);

        if ($result['success']) {
            // Automatically attempt AWB allocation for seamless 1-click fulfillment
            $awbResult = $shiprocket->generateAwb($order);
            $msg = 'Order successfully pushed to Shiprocket (Shipment #' . $result['shipment_id'] . ').';
            if ($awbResult['success'] && !empty($awbResult['awb_code'])) {
                $msg .= ' AWB Assigned: ' . $awbResult['awb_code'] . ' (' . ($awbResult['courier_name'] ?? 'Courier') . ')';
            }
            return back()->with('success', $msg);
        }

        return back()->with('error', $result['message'] ?? 'Failed to push order to Shiprocket.');
    }

    public function shiprocketAwb(Order $order, ShiprocketService $shiprocket)
    {
        $result = $shiprocket->generateAwb($order);

        if ($result['success']) {
            return back()->with('success', 'AWB Assigned: ' . $result['awb_code'] . ' (' . ($result['courier_name'] ?? 'Courier') . ')');
        }

        return back()->with('error', $result['message'] ?? 'Failed to assign AWB.');
    }

    public function shiprocketPickup(Order $order, ShiprocketService $shiprocket)
    {
        $result = $shiprocket->requestPickup($order);

        if ($result['success']) {
            return back()->with('success', 'Courier pickup scheduled successfully.');
        }

        return back()->with('error', $result['message'] ?? 'Failed to schedule courier pickup.');
    }
}
