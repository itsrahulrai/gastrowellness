<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Order Received</title>
<style>
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 0; color: #333333; line-height: 1.5; }
  .wrapper { max-width: 650px; margin: 24px auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 14px rgba(0,0,0,0.06); border: 1px solid #e5e7eb; }
  .header { background: #0F766E; padding: 28px 36px; text-align: center; color: #ffffff; }
  .header h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
  .header p { margin: 6px 0 0; font-size: 14px; color: #CFFFDC; }
  .body { padding: 32px 36px; }
  .badge-alert { display: inline-block; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; margin-bottom: 20px; }
  .section-title { font-size: 15px; font-weight: 700; color: #0F766E; text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 10px; border-bottom: 2px solid #f0fdf4; padding-bottom: 6px; }
  .meta-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; }
  .meta-table { width: 100%; border-collapse: collapse; font-size: 14px; }
  .meta-table td { padding: 6px 0; }
  .meta-table td.label { color: #64748b; width: 40%; font-weight: 500; }
  .meta-table td.val { color: #0f172a; font-weight: 600; text-align: right; }
  .items-table { width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 10px; margin-bottom: 20px; }
  .items-table th { background: #0F766E; color: #ffffff; padding: 10px 12px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
  .items-table td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
  .totals { margin-top: 10px; margin-bottom: 24px; }
  .totals-table { width: 100%; border-collapse: collapse; font-size: 14px; }
  .totals-table td { padding: 5px 0; }
  .totals-table td.label { color: #64748b; text-align: right; padding-right: 16px; }
  .totals-table td.val { text-align: right; font-weight: 600; width: 120px; }
  .totals-table tr.grand-total td { font-size: 16px; font-weight: 700; color: #0F766E; border-top: 2px solid #0F766E; padding-top: 10px; }
  .action-wrap { text-align: center; margin: 32px 0 16px; }
  .btn { display: inline-block; background: #0F766E; color: #ffffff !important; padding: 13px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; box-shadow: 0 2px 6px rgba(15,118,110,0.3); }
  .footer { background: #f8fafc; padding: 18px 36px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <h1>🔔 New Order Received!</h1>
    <p>Gastro Wellness E-Commerce Platform</p>
  </div>
  <div class="body">
    <div class="badge-alert">
      ✓ Action Required: New order placed on your store
    </div>

    <p style="margin:0 0 16px; font-size:15px;">
      Hello Gastrowellness, a new order <strong>#{{ $order->order_number }}</strong> has just been placed. Here are the order and customer details:
    </p>

    {{-- Order Meta Info --}}
    <div class="section-title">Order Overview</div>
    <div class="meta-box">
      <table class="meta-table">
        <tr>
          <td class="label">Order Number</td>
          <td class="val">#{{ $order->order_number }}</td>
        </tr>
        <tr>
          <td class="label">Date & Time</td>
          <td class="val">{{ $order->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
          <td class="label">Payment Method</td>
          <td class="val">{{ strtoupper($order->payment_method) }}</td>
        </tr>
        <tr>
          <td class="label">Payment Status</td>
          <td class="val">
            <span style="color: {{ $order->payment_status === 'paid' ? '#059669' : ($order->payment_status === 'failed' ? '#dc2626' : '#d97706') }};">
              {{ ucfirst($order->payment_status) }}
            </span>
          </td>
        </tr>
        <tr>
          <td class="label">Order Status</td>
          <td class="val">{{ ucfirst($order->status) }}</td>
        </tr>
        @if($order->payment && $order->payment->payment_id)
        <tr>
          <td class="label">Razorpay Payment ID</td>
          <td class="val" style="font-family:monospace;font-size:12px;">{{ $order->payment->payment_id }}</td>
        </tr>
        @endif
      </table>
    </div>

    {{-- Customer & Shipping Details --}}
    <div class="section-title">Customer & Delivery Details</div>
    <div class="meta-box">
      <table class="meta-table">
        <tr>
          <td class="label">Customer Name</td>
          <td class="val">{{ $order->shipping_name }}</td>
        </tr>
        <tr>
          <td class="label">Mobile Phone</td>
          <td class="val">
            <a href="tel:{{ $order->shipping_phone }}" style="color:#0F766E;text-decoration:none;">{{ $order->shipping_phone }}</a>
          </td>
        </tr>
        <tr>
          <td class="label">Customer Email</td>
          <td class="val">{{ $order->user->email ?? 'N/A' }}</td>
        </tr>
        <tr>
          <td class="label">Delivery Address</td>
          <td class="val" style="font-weight:400;text-align:right;">
            {{ $order->shipping_address_line1 }}
            @if($order->shipping_address_line2)<br>{{ $order->shipping_address_line2 }}@endif
            <br>{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}
            <br>{{ $order->shipping_country }}
          </td>
        </tr>
        @if($order->notes)
        <tr>
          <td class="label">Order Notes</td>
          <td class="val" style="font-weight:normal;color:#64748b;">{{ $order->notes }}</td>
        </tr>
        @endif
      </table>
    </div>

    {{-- Order Items --}}
    <div class="section-title">Ordered Items</div>
    <table class="items-table">
      <thead>
        <tr>
          <th>Product</th>
          <th style="text-align:center;">Qty</th>
          <th style="text-align:right;">Price</th>
          <th style="text-align:right;">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $item)
        @php
          $unitPrice = ($item->sale_price && $item->sale_price > 0)
              ? (float) $item->sale_price
              : (($item->total && $item->quantity) ? ((float) $item->total / (int) $item->quantity) : (float) $item->price);
          $hasDiscount = (float) $item->price > $unitPrice;
        @endphp
        <tr>
          <td>
            <strong>{{ $item->product_name ?? $item->product->name ?? 'Product' }}</strong>
            @if($item->variant_label ?? $item->variant_name ?? null)
              <div style="font-size:12px;color:#64748b;">Variant: {{ $item->variant_label ?? $item->variant_name }}</div>
            @endif
          </td>
          <td style="text-align:center;">{{ $item->quantity }}</td>
          <td style="text-align:right;">
            <strong>₹{{ money_num($unitPrice) }}</strong>
            @if($hasDiscount)
              <br><span style="font-size:11px;color:#94a3b8;text-decoration:line-through;">₹{{ money_num($item->price) }}</span>
            @endif
          </td>
          <td style="text-align:right;font-weight:700;color:#0f172a;">₹{{ money_num($item->total) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    {{-- Financial Totals --}}
    <div class="totals">
      <table class="totals-table">
        <tr>
          <td class="label">Subtotal</td>
          <td class="val">₹{{ money_num($order->subtotal) }}</td>
        </tr>
        @if($order->discount_amount > 0)
        <tr>
          <td class="label">Discount ({{ $order->coupon_code }})</td>
          <td class="val" style="color:#059669;">- ₹{{ money_num($order->discount_amount) }}</td>
        </tr>
        @endif
        @if($order->shipping_charge > 0)
        <tr>
          <td class="label">Shipping Charge</td>
          <td class="val">₹{{ money_num($order->shipping_charge) }}</td>
        </tr>
        @else
        <tr>
          <td class="label">Shipping</td>
          <td class="val" style="color:#059669;">Free</td>
        </tr>
        @endif
        @if($order->tax_amount > 0)
        <tr>
          <td class="label">Tax (GST)</td>
          <td class="val">₹{{ money_num($order->tax_amount) }}</td>
        </tr>
        @endif
        <tr class="grand-total">
          <td class="label">Total Amount</td>
          <td class="val">₹{{ money_num($order->total) }}</td>
        </tr>
      </table>
    </div>

    {{-- Admin Call to Action --}}
    <div class="action-wrap">
      <a href="{{ route('admin.orders.show', $order->id) }}" class="btn">
        View Order in Admin Panel →
      </a>
    </div>
  </div>

  <div class="footer">
    This is an automated notification from {{ config('app.name', 'Gastro Wellness') }}.<br>
    Destination: {{ config('mail.admin_address', 'gastrowellness1234@gmail.com') }}
  </div>
</div>
</body>
</html>

