<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value',
        'min_order_value', 'max_discount',
        'uses_limit', 'uses_count', 'per_user_limit',
        'is_active', 'expires_at',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'expires_at'      => 'date',
        'value'           => 'decimal:2',
        'min_order_value' => 'decimal:2',
        'max_discount'    => 'decimal:2',
    ];

    // Kiểm tra coupon còn hợp lệ không
    public function isValid(): bool
    {
        return $this->is_active
            && (!$this->expires_at || $this->expires_at->isFuture())
            && (!$this->uses_limit || $this->uses_count < $this->uses_limit);
    }

    // Tính tiền được giảm
    public function calculateDiscount(float $subtotal): float
    {
        // Mã freeship không trừ vào tiền sản phẩm
        if ($this->type === 'freeship') return 0;
        if ($subtotal < $this->min_order_value) return 0;

        $discount = $this->type === 'percent'
            ? $subtotal * ($this->value / 100)
            : $this->value;

        // Nếu có giới hạn giảm tối đa
        if ($this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        return $discount;
    }

    // Tính tiền ship được giảm (chỉ áp dụng cho mã freeship)
    // value = 0 => miễn toàn bộ phí ship; value > 0 => giảm tối đa value đồng
    public function calculateShippingDiscount(float $subtotal, float $shippingFee): float
    {
        if ($this->type !== 'freeship' || $subtotal < $this->min_order_value) return 0;

        $discount = $this->value > 0 ? min((float) $this->value, $shippingFee) : $shippingFee;

        if ($this->max_discount) {
            $discount = min($discount, (float) $this->max_discount);
        }

        return $discount;
    }

    // Kiểm tra người dùng đã dùng coupon này chưa
    public function usedByUser(int $userId): int
    {
        return \App\Models\Order::where('coupon_id', $this->id)
            ->where('user_id', $userId)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->count();
    }
}
