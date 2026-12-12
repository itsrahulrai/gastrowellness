<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'coupon_id',
        'shipping_name', 'shipping_phone', 'shipping_address_line1',
        'shipping_address_line2', 'shipping_city', 'shipping_state',
        'shipping_pincode', 'shipping_country',
        'subtotal', 'shipping_charge', 'tax_amount', 'discount_amount', 'total',
        'coupon_code', 'status', 'payment_method', 'payment_status',
        'notes', 'tracking_number', 'shipping_partner', 'delivered_at',
        'shiprocket_order_id', 'shiprocket_shipment_id', 'shiprocket_awb',
        'shiprocket_courier_name', 'shiprocket_status', 'shiprocket_response',
    ];

    protected $casts = [
        'subtotal'            => 'decimal:2',
        'shipping_charge'     => 'decimal:2',
        'tax_amount'          => 'decimal:2',
        'discount_amount'     => 'decimal:2',
        'total'               => 'decimal:2',
        'delivered_at'        => 'datetime',
        'shiprocket_response' => 'array',
    ];

    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
    public function coupon(): BelongsTo    { return $this->belongsTo(Coupon::class); }
    public function items(): HasMany       { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne      { return $this->hasOne(Payment::class); }
    public function returnRequest(): HasOne { return $this->hasOne(ReturnRequest::class); }

    public static function generateOrderNumber(): string
    {
        return 'GW-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'          => '<span class="badge" style="background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;font-weight:600;padding:5px 10px;border-radius:6px;">Pending</span>',
            'confirmed'        => '<span class="badge" style="background:#E8F5EE;color:#053D2E;border:1px solid rgba(5,61,46,0.25);font-weight:600;padding:5px 10px;border-radius:6px;">Confirmed</span>',
            'processing'       => '<span class="badge" style="background:#EDE9FE;color:#6D28D9;border:1px solid #DDD6FE;font-weight:600;padding:5px 10px;border-radius:6px;">Processing</span>',
            'shipped'          => '<span class="badge" style="background:#E0E7FF;color:#3730A3;border:1px solid #C7D2FE;font-weight:600;padding:5px 10px;border-radius:6px;">Shipped</span>',
            'out_for_delivery' => '<span class="badge" style="background:#DCFCE7;color:#15803D;border:1px solid #BBF7D0;font-weight:600;padding:5px 10px;border-radius:6px;">Out for Delivery</span>',
            'delivered'        => '<span class="badge" style="background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;font-weight:600;padding:5px 10px;border-radius:6px;">Delivered</span>',
            'cancelled'        => '<span class="badge" style="background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;font-weight:600;padding:5px 10px;border-radius:6px;">Cancelled</span>',
            'returned'         => '<span class="badge" style="background:#F3E8FF;color:#7E22CE;border:1px solid #E9D5FF;font-weight:600;padding:5px 10px;border-radius:6px;">Returned</span>',
            'refunded'         => '<span class="badge" style="background:#F1F5F9;color:#475569;border:1px solid #CBD5E1;font-weight:600;padding:5px 10px;border-radius:6px;">Refunded</span>',
            default            => '<span class="badge" style="background:#F1F5F9;color:#475569;border:1px solid #CBD5E1;font-weight:600;padding:5px 10px;border-radius:6px;">' . ucfirst($this->status) . '</span>',
        };
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function canBeReturned(): bool
    {
        return $this->status === 'delivered' && $this->delivered_at
            && $this->delivered_at->diffInDays(now()) <= 7;
    }
}
