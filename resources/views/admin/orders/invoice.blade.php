@php
    $logoDataUri = null;
    $siteLogo = setting('site_logo');
    $logoPath = null;
    if ($siteLogo && file_exists(public_path('storage/' . $siteLogo))) {
        $logoPath = public_path('storage/' . $siteLogo);
    } elseif ($siteLogo && file_exists(storage_path('app/public/' . $siteLogo))) {
        $logoPath = storage_path('app/public/' . $siteLogo);
    } elseif (file_exists(public_path('template/media/logo.png'))) {
        $logoPath = public_path('template/media/logo.png');
    }

    if ($logoPath && file_exists($logoPath)) {
        $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
        $mime = $ext === 'png' ? 'image/png' : ($ext === 'jpg' || $ext === 'jpeg' ? 'image/jpeg' : 'image/' . $ext);
        $logoDataUri = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        body { margin: 0; padding: 20px; color: #333; }
        .header { border-bottom: 3px solid #0F766E; padding-bottom: 20px; margin-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #0F766E; }
        .invoice-title { font-size: 18px; color: #253D2C; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        .items-table th { background: #0F766E; color: white; padding: 8px 10px; text-align: left; }
        .items-table td { padding: 8px 10px; border-bottom: 1px solid #e9ecef; }
        .items-table tr:nth-child(even) td { background: #f8f9fa; }
        .totals-table td { padding: 5px 10px; }
        .totals-table .total-row td { font-weight: bold; font-size: 14px; border-top: 2px solid #0F766E; padding-top: 8px; }
        .info-box { border: 1px solid #e9ecef; border-radius: 6px; padding: 12px; }
        .label { color: #6c757d; font-size: 11px; }
    </style>
</head>
<body>
<div class="header">
    <table>
        <tr>
            <td width="60%" style="vertical-align:top;">
                @if($logoDataUri)
                    <img src="{{ $logoDataUri }}" alt="{{ setting('site_name', 'Gastro Wellness') }}" style="max-height: 55px; max-width: 230px; object-fit: contain; margin-bottom: 8px; display: block;">
                @else
                    <div class="company-name">{{ setting('site_name', 'Gastro Wellness') }}</div>
                @endif
                <div style="color:#6c757d;margin-top:3px;font-size:11px;line-height:1.4;">{{ setting('site_address', 'Your Business Address') }}</div>
                <div style="color:#4b5563;font-size:11px;margin-top:4px;">
                    @if(setting('site_phone'))<span><strong>Phone:</strong> {{ setting('site_phone') }}</span>@endif
                    @if(setting('site_phone') && setting('site_email')) &nbsp;|&nbsp; @endif
                    @if(setting('site_email'))<span><strong>Email:</strong> {{ setting('site_email') }}</span>@endif
                </div>
            </td>
            <td width="40%" style="text-align:right;vertical-align:top;">
                <div class="invoice-title">TAX INVOICE</div>
                <div style="margin-top:8px;">
                    <strong>#{{ $order->order_number }}</strong><br>
                    <span class="label">Date: </span>{{ $order->created_at->format('d M Y') }}<br>
                    <span class="label">Payment: </span><strong>{{ ucfirst($order->payment_status) }}</strong>
                </div>
            </td>
        </tr>
    </table>
</div>

<table style="margin-bottom:20px;">
    <tr>
        <td width="50%" style="padding-right:20px;">
            <div class="info-box">
                <div class="label" style="margin-bottom:6px;font-weight:bold;">BILL TO</div>
                <strong>{{ $order->shipping_name }}</strong><br>
                {{ $order->shipping_address_line1 }}<br>
                @if($order->shipping_address_line2){{ $order->shipping_address_line2 }}<br>@endif
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_pincode }}<br>
                <strong>Phone:</strong> {{ $order->shipping_phone }}
            </div>
        </td>
        <td width="50%">
            <div class="info-box">
                <div class="label" style="margin-bottom:6px;font-weight:bold;">ORDER DETAILS</div>
                <table>
                    <tr><td class="label">Order Number:</td><td><strong>{{ $order->order_number }}</strong></td></tr>
                    <tr><td class="label">Order Date:</td><td>{{ $order->created_at->format('d M Y') }}</td></tr>
                    <tr><td class="label">Payment Method:</td><td>{{ strtoupper($order->payment_method) }}</td></tr>
                    <tr><td class="label">Order Status:</td><td>{{ ucfirst($order->status) }}</td></tr>
                </table>
            </div>
        </td>
    </tr>
</table>

<table class="items-table" style="margin-bottom:20px;">
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>SKU</th>
            <th>Variant</th>
            <th style="text-align:right;">Price</th>
            <th style="text-align:center;">Qty</th>
            <th style="text-align:right;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $i => $item)
        @php
            $unitPrice = ($item->sale_price && $item->sale_price > 0)
                ? (float) $item->sale_price
                : (($item->total && $item->quantity) ? ((float) $item->total / (int) $item->quantity) : (float) $item->price);
            $hasDiscount = (float) $item->price > $unitPrice;
        @endphp
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->product_name }}</td>
            <td>{{ $item->product_sku }}</td>
            <td>{{ $item->variant_label ?? '—' }}</td>
            <td style="text-align:right;">
                ₹{{ money_num($unitPrice) }}
                @if($hasDiscount)
                    <br><span style="font-size:10px;color:#888;text-decoration:line-through;">₹{{ money_num($item->price) }}</span>
                @endif
            </td>
            <td style="text-align:center;">{{ $item->quantity }}</td>
            <td style="text-align:right;">₹{{ money_num($item->total) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<table style="margin-left:auto;width:260px;" class="totals-table">
    <tr><td>Subtotal</td><td style="text-align:right;">₹{{ money_num($order->subtotal) }}</td></tr>
    @if($order->discount_amount > 0)
    <tr><td>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</td>
        <td style="text-align:right;color:green;">-₹{{ money_num($order->discount_amount) }}</td></tr>
    @endif
    <tr>
        <td>Shipping Charge</td>
        <td style="text-align:right;">
            @if($order->shipping_charge > 0)
                ₹{{ money_num($order->shipping_charge) }}
            @else
                <span style="color:#059669;font-weight:bold;">FREE</span>
            @endif
        </td>
    </tr>
    @if($order->tax_amount > 0)
    <tr><td>Tax</td><td style="text-align:right;">₹{{ money_num($order->tax_amount) }}</td></tr>
    @endif
    <tr class="total-row">
        <td>TOTAL</td><td style="text-align:right;color:#000;font-size:15px;">₹{{ money_num($order->total) }}</td>
    </tr>
</table>

<div style="margin-top:40px;border-top:1px solid #e9ecef;padding-top:16px;color:#6c757d;text-align:center;font-size:11px;">
    Thank you for shopping with Gastro Wellness For support: {{ setting('site_email') }}
</div>
</body>
</html>
