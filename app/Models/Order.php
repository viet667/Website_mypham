<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'coupon_id', 'shipping_coupon_id', 'order_code',
        'receiver_name', 'receiver_phone', 'receiver_address',
        'subtotal', 'discount', 'shipping_fee', 'total',
        'status', 'payment_method', 'note',
        'confirmed_at', 'shipped_at', 'delivered_at', 'cancelled_at',
    ];

    protected $casts = [
        'confirmed_at'  => 'datetime',
        'shipped_at'    => 'datetime',
        'delivered_at'  => 'datetime',
        'cancelled_at'  => 'datetime',
        'subtotal'      => 'decimal:2',
        'discount'      => 'decimal:2',
        'shipping_fee'  => 'decimal:2',
        'total'         => 'decimal:2',
    ];

    // Nhãn tiếng Việt cho từng trạng thái
    const STATUS_LABELS = [
        'pending'    => 'Chờ xác nhận',
        'confirmed'  => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'delivered'  => 'Đã giao',
        'cancelled'  => 'Đã hủy',
        'refunded'   => 'Hoàn tiền',
    ];

    // Quan hệ
    public function user()    { return $this->belongsTo(User::class); }
    public function coupon()  { return $this->belongsTo(Coupon::class); }
    public function shippingCoupon() { return $this->belongsTo(Coupon::class, 'shipping_coupon_id'); }
    public function items()   { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }

    // Lấy nhãn trạng thái tiếng Việt: $order->status_label
    public function getStatusLabelAttribute()
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    // Tự động tạo mã đơn hàng khi tạo mới
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_code = 'BS' . strtoupper(Str::random(8));
        });
    }
}
