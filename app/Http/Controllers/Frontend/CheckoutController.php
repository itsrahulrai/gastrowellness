<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService,
        private PaymentService $paymentService
    ) {}

    public function index()
    {
        $items = $this->cartService->getItems();
        if ($items->isEmpty()) return redirect()->route('cart.index')->with('error', 'Your cart is empty.');

        $totals    = $this->cartService->totals(session('coupon_code'));
        $addresses = Auth::check() ? Auth::user()->addresses : collect();

        return view('frontend.checkout.index', compact('items', 'totals', 'addresses'));
    }

    public function process(Request $request)
    {
        if ($request->has('shipping_phone')) {
            $cleanedPhone = preg_replace('/[^0-9]/', '', (string)$request->shipping_phone);
            if (strlen($cleanedPhone) > 10) {
                $cleanedPhone = substr($cleanedPhone, -10);
            }
            $request->merge(['shipping_phone' => $cleanedPhone]);
        }
        if ($request->has('shipping_email')) {
            $request->merge(['shipping_email' => strtolower(trim((string) $request->shipping_email))]);
        }
        if ($request->has('shipping_pincode')) {
            $cleanedPin = preg_replace('/[^0-9]/', '', (string)$request->shipping_pincode);
            $cleanedPin = substr($cleanedPin, 0, 6);
            $request->merge(['shipping_pincode' => $cleanedPin]);
        }

        $data = $request->validate([
            'shipping_name'          => ['required', 'string', 'min:2', 'max:100', "regex:/^[a-zA-Z\s.\-']+$/"],
            'shipping_phone'         => ['required', 'regex:/^[0-9]{10}$/'],
            'shipping_email'         => ['required', 'email', 'max:150', 'regex:/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}$/'],
            'shipping_address_line1' => 'required|string|max:200',
            'shipping_address_line2' => 'nullable|string|max:200',
            'shipping_city'          => 'required|string|max:100',
            'shipping_state'         => 'required|string|max:100',
            'shipping_pincode'       => ['required', 'regex:/^[0-9]{6}$/'],
            'payment_method'         => 'required|in:razorpay',
            'notes'                  => 'nullable|string|max:500',
        ], [
            'shipping_name.regex'    => 'Full name must contain letters only (no numbers).',
            'shipping_phone.regex'   => 'Mobile phone number must be exactly 10 digits.',
            'shipping_email.regex'   => 'Please enter a valid email address (e.g. name@gmail.com).',
            'shipping_pincode.regex' => 'Pincode must be exactly 6 digits.',
        ]);

        $items = $this->cartService->getItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        // Resolve customer account (Auto-Account Guest Checkout)
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            $phone10 = $data['shipping_phone'];
            $email   = !empty($data['shipping_email']) ? strtolower(trim($data['shipping_email'])) : null;

            $user = User::where(function ($q) use ($phone10, $email) {
                $q->where('phone', $phone10)
                  ->orWhere('phone', '+91' . $phone10)
                  ->orWhere('phone', '91' . $phone10);
                if ($email) {
                    $q->orWhere('email', $email);
                }
            })->first();

            if (!$user) {
                $user = User::create([
                    'name'      => $data['shipping_name'],
                    'phone'     => $phone10,
                    'email'     => $email,
                    'password'  => Str::random(24),
                    'is_active' => true,
                ]);
            } elseif (empty($user->email) && $email && !User::where('email', $email)->exists()) {
                $user->update(['email' => $email]);
            }

            // Merge guest cart BEFORE Auth::login() regenerates session ID, then auto-login
            $this->cartService->mergeTo($user->id);
            Auth::login($user, true);
        }

        // Save first shipping address automatically if customer has none
        if ($user->addresses()->count() === 0) {
            Address::create([
                'user_id'       => $user->id,
                'name'          => $data['shipping_name'],
                'phone'         => $data['shipping_phone'],
                'address_line1' => $data['shipping_address_line1'],
                'address_line2' => $data['shipping_address_line2'] ?? null,
                'city'          => $data['shipping_city'],
                'state'         => $data['shipping_state'],
                'pincode'       => $data['shipping_pincode'],
                'country'       => 'India',
                'type'          => 'home',
                'is_default'    => true,
            ]);
        }

        $order = $this->orderService->createFromCart(array_merge(
            $data,
            [
                'user_id'     => $user->id,
                'coupon_code' => session('coupon_code'),
            ]
        ));

        session()->push('guest_order_numbers', $order->order_number);
        session()->forget('coupon_code');

        if ($request->payment_method === 'razorpay') {
            $rpData = $this->paymentService->createRazorpayOrder($order);
            return view('frontend.checkout.razorpay', compact('order', 'rpData'));
        }
            // Fire the event immediately for COD orders
            event(new \App\Events\OrderPlaced($order));

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function razorpayCallback(Request $request)
    {
        $success = $this->paymentService->verifyAndCapture($request->all());

        if ($success) {
            $orderNumber = \App\Models\Payment::where('razorpay_order_id', $request->razorpay_order_id)
                ->first()?->order?->order_number;
            return redirect()->route('checkout.success', $orderNumber);
        }

        return redirect()->route('checkout.failure')->with('error', 'Payment verification failed.');
    }

    public function success(string $orderNumber)
    {
        $order = \App\Models\Order::where('order_number', $orderNumber)
            ->with('items.product')
            ->firstOrFail();

        $isOwner = Auth::check() && $order->user_id === Auth::id();
        $isGuestOrder = in_array($order->order_number, session('guest_order_numbers', []), true);

        if (!$isOwner && !$isGuestOrder) {
            abort(404);
        }

        return view('frontend.checkout.success', compact('order'));
    }

    public function failure()
    {
        return view('frontend.checkout.failure');
    }

    public function processQueue()
    {
        try {
            if (\Illuminate\Support\Facades\DB::table('jobs')->exists()) {
                \Illuminate\Support\Facades\Artisan::call('queue:work', [
                    '--stop-when-empty' => true,
                    '--tries'           => 3,
                    '--timeout'         => 60,
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Background queue runner error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
