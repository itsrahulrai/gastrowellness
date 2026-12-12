<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $items  = $this->cartService->getItems();
        $totals = $this->cartService->totals(session('coupon_code'));

        $activeCoupons = Coupon::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
            })
            ->orderBy('id', 'desc')
            ->get()
            ->filter->isValid();

        return view('frontend.cart.index', compact('items', 'totals', 'activeCoupons'));
    }

    public function drawer()
    {
        $drawerItems = $this->cartService->getItems();
        $drawerTotals = $this->cartService->totals(session('coupon_code'));
        $html = view('partials.drawer-cart-items', compact('drawerItems'))->render();

        return response()->json([
            'success'  => true,
            'count'    => $this->cartService->count(),
            'subtotal' => money($drawerTotals['subtotal'] ?? 0),
            'html'     => $html,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,id',
            'quantity'           => 'integer|min:1|max:50',
            'product_variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $this->cartService->add(
            $request->product_id,
            $request->input('quantity', 1),
            $request->product_variant_id
        );

        if ($request->ajax()) {
            $drawerItems = $this->cartService->getItems();
            $drawerTotals = $this->cartService->totals(session('coupon_code'));
            $html = view('partials.drawer-cart-items', compact('drawerItems'))->render();

            return response()->json([
                'success'  => true,
                'message'  => 'Item added to cart!',
                'count'    => $this->cartService->count(),
                'subtotal' => money($drawerTotals['subtotal'] ?? 0),
                'html'     => $html,
            ]);
        }

        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, int $cartId)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:50']);
        $this->cartService->update($cartId, $request->quantity);

        $totals = $this->cartService->totals(session('coupon_code'));
        $item   = \App\Models\Cart::with(['product', 'productVariant'])->find($cartId);

        if ($request->ajax()) {
            $drawerItems = $this->cartService->getItems();
            $html = view('partials.drawer-cart-items', compact('drawerItems'))->render();

            return response()->json([
                'success'            => true,
                'count'              => $this->cartService->count(),
                'item_line_total'    => $item ? money($item->line_total) : null,
                'item_quantity'      => $item ? $item->quantity : (int) $request->quantity,
                'subtotal'           => money($totals['subtotal'] ?? 0),
                'formatted_subtotal' => money($totals['subtotal'] ?? 0),
                'formatted_discount' => money($totals['discount'] ?? 0),
                'has_discount'       => ($totals['discount'] ?? 0) > 0,
                'formatted_shipping' => ($totals['shippingCharge'] ?? 0) > 0 ? money($totals['shippingCharge']) : 'FREE',
                'is_free_shipping'   => ($totals['shippingCharge'] ?? 0) <= 0,
                'formatted_total'    => money($totals['total'] ?? 0),
                'totals'             => $totals,
                'html'               => $html,
            ]);
        }

        return back();
    }

    public function remove(int $cartId)
    {
        $this->cartService->remove($cartId);

        if (request()->ajax()) {
            $drawerItems = $this->cartService->getItems();
            $drawerTotals = $this->cartService->totals(session('coupon_code'));
            $html = view('partials.drawer-cart-items', compact('drawerItems'))->render();

            return response()->json([
                'success'  => true,
                'count'    => $this->cartService->count(),
                'subtotal' => money($drawerTotals['subtotal'] ?? 0),
                'html'     => $html,
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);
        $code   = strtoupper(trim($request->coupon_code));

        $currentCoupon = session('coupon_code');
        if ($currentCoupon && strtoupper($currentCoupon) === $code) {
            if ($request->ajax()) {
                return response()->json([
                    'success'         => false,
                    'already_applied' => true,
                    'message'         => 'Coupon ' . $code . ' is already applied to your cart.'
                ]);
            }
            return back()->with('info', 'Coupon ' . $code . ' is already applied.');
        }

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValid()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.']);
            }
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $subtotal = $this->cartService->getItems()->sum(fn($i) => $i->line_total);
        if ($subtotal < $coupon->min_order_amount) {
            $msg = 'Minimum order amount ' . money($coupon->min_order_amount) . ' required for this coupon.';
            if ($request->ajax()) return response()->json(['success' => false, 'message' => $msg]);
            return back()->with('error', $msg);
        }

        session(['coupon_code' => $code]);
        $totals = $this->cartService->totals($code);

        if ($request->ajax()) {
            return response()->json([
                'success'            => true,
                'coupon_code'        => $code,
                'discount'           => $totals['discount'],
                'formatted_discount' => money($totals['discount']),
                'formatted_subtotal' => money($totals['subtotal']),
                'formatted_shipping' => ($totals['shippingCharge'] ?? 0) > 0 ? money($totals['shippingCharge']) : 'FREE',
                'is_free_shipping'   => ($totals['shippingCharge'] ?? 0) <= 0,
                'formatted_total'    => money($totals['total']),
                'message'            => 'Coupon ' . $code . ' applied! You saved ' . money($totals['discount']),
                'totals'             => $totals,
            ]);
        }

        return back()->with('success', 'Coupon applied!');
    }

    public function removeCoupon(Request $request)
    {
        session()->forget('coupon_code');
        $totals = $this->cartService->totals();

        if ($request->ajax()) {
            return response()->json([
                'success'            => true,
                'message'            => 'Coupon removed successfully.',
                'formatted_subtotal' => money($totals['subtotal']),
                'formatted_shipping' => ($totals['shippingCharge'] ?? 0) > 0 ? money($totals['shippingCharge']) : 'FREE',
                'is_free_shipping'   => ($totals['shippingCharge'] ?? 0) <= 0,
                'formatted_total'    => money($totals['total']),
                'totals'             => $totals,
            ]);
        }

        return back()->with('success', 'Coupon removed.');
    }
}
