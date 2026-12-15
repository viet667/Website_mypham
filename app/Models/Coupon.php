<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Coupon extends Model
{
    // Rule phí ship: đơn từ 500k miễn phí, dưới 500k phí 30k
    const FREE_SHIP_THRESHOLD = 500000;
    const SHIPPING_FEE        = 30000;

    protected $fillable = [
        'code', 'description', 'type', 'value',
        'min_order_value', 'max_discount',
        'uses_limit', 'uses_count', 'per_user_limit',
        'is_active', 'is_public', 'expires_at',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'is_public'       => 'boolean',
        'expires_at'      => 'date',
        'value'           => 'decimal:2',
        'min_order_value' => 'decimal:2',
        'max_discount'    => 'decimal:2',
    ];

    // Người dùng đã nhận voucher
    public function claimedUsers()
    {
        return $this->belongsToMany(User::class, 'coupon_user')->withTimestamps();
    }

    // Voucher đang hiển thị ở Kho Voucher: công khai + đang bật + chưa hết hạn
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('is_public', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()));
    }

    // Thêm voucher vào ví của user (bỏ qua nếu đã có). Trả về true nếu vừa thêm mới.
    public function grantTo(int $userId): bool
    {
        return DB::table('coupon_user')->insertOrIgnore([
            'coupon_id'  => $this->id,
            'user_id'    => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]) > 0;
    }

    // Phí ship gốc theo tạm tính
    public static function baseShippingFee(float $subtotal): float
    {
        return $subtotal >= self::FREE_SHIP_THRESHOLD ? 0 : self::SHIPPING_FEE;
    }

    // Hết hạn: ngày hết hạn tính hết cả ngày đó
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->copy()->endOfDay()->isPast();
    }

    public function isExhausted(): bool
    {
        return $this->uses_limit && $this->uses_count >= $this->uses_limit;
    }

    // Kiểm tra coupon còn hợp lệ không
    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired() && !$this->isExhausted();
    }

    public function isClaimedBy(int $userId): bool
    {
        return $this->claimedUsers()->where('user_id', $userId)->exists();
    }

    // Mô tả ngắn: "Giảm 10% tối đa 30.000đ", "Freeship tối đa 70.000đ"...
    public function getLabelAttribute(): string
    {
        $max = $this->max_discount ? ' tối đa ' . number_format($this->max_discount) . 'đ' : '';

        return match ($this->type) {
            'percent'  => 'Giảm ' . rtrim(rtrim($this->value, '0'), '.') . '%' . $max,
            'fixed'    => 'Giảm ' . number_format($this->value) . 'đ',
            'freeship' => $this->value > 0
                ? 'Freeship tối đa ' . number_format(min($this->value, $this->max_discount ?: $this->value)) . 'đ'
                : 'Miễn phí vận chuyển' . $max,
            default    => '',
        };
    }

    /**
     * Lý do người dùng không dùng được voucher cho đơn này (null = dùng được).
     * Dùng chung cho: áp mã ở giỏ hàng, hiển thị giỏ/thanh toán, và lúc đặt hàng.
     */
    public function unusableReason(?int $userId, float $subtotal): ?string
    {
        if (!$userId)              return 'Vui lòng đăng nhập để dùng voucher';
        if (!$this->is_active)     return 'Voucher đã ngừng áp dụng';
        if ($this->isExpired())    return 'Voucher đã hết hạn';
        if ($this->isExhausted())  return 'Voucher đã hết lượt sử dụng';
        if (!$this->isClaimedBy($userId)) return 'Bạn chưa nhận voucher này';
        if ($this->usedByUser($userId) >= $this->per_user_limit) {
            return 'Bạn đã dùng hết lượt của voucher này';
        }
        if ($subtotal < $this->min_order_value) {
            return 'Mua thêm ' . number_format($this->min_order_value - $subtotal) . 'đ để dùng voucher này';
        }
        if ($this->type === 'freeship' && self::baseShippingFee($subtotal) == 0) {
            return 'Đơn hàng đã được miễn phí vận chuyển';
        }

        return null;
    }

    /**
     * Mỗi đơn dùng tối đa 1 voucher cho mỗi "slot":
     *   product  = voucher giảm tiền hàng (percent/fixed)
     *   shipping = voucher freeship
     * Mỗi slot lưu mã trong 1 key session riêng.
     */
    const SESSION_KEYS = [
        'product'  => 'coupon_code',
        'shipping' => 'shipping_coupon_code',
    ];

    public function slot(): string
    {
        return $this->type === 'freeship' ? 'shipping' : 'product';
    }

    public function sessionKey(): string
    {
        return self::SESSION_KEYS[$this->slot()];
    }

    public static function forgetSelected(): void
    {
        session()->forget([...array_values(self::SESSION_KEYS), 'coupon_discount']);
    }

    /**
     * Tính tiền cho giỏ hàng theo các voucher đang chọn trong session.
     * Luôn tính lại theo giỏ hiện tại (không tin số tiền lưu sẵn), vì giỏ có thể đã đổi.
     * Điều kiện "đơn tối thiểu" của cả 2 voucher đều so với tạm tính (trước giảm giá).
     */
    public static function summaryForCart(?int $userId, float $subtotal): array
    {
        $shippingFee = self::baseShippingFee($subtotal);
        $result = [
            'coupons'      => [],   // slot => Coupon (đang chọn, kể cả chưa dùng được)
            'couponErrors' => [],   // slot => lý do chưa áp dụng được
            'discount'     => 0,
            'shippingFee'  => $shippingFee,
        ];

        foreach (self::SESSION_KEYS as $slot => $key) {
            $code = session($key);
            if (!$code) continue;

            $coupon = self::where('code', $code)->first();
            if (!$coupon) {
                // Admin đã xóa voucher
                session()->forget($key);
                $result['couponErrors'][$slot] = "Voucher {$code} không còn tồn tại";
                continue;
            }
            if ($coupon->slot() !== $slot) {
                // Admin đổi loại voucher sau khi khách đã chọn
                session()->forget($key);
                $result['couponErrors'][$slot] = "Voucher {$code} đã thay đổi, vui lòng chọn lại";
                continue;
            }

            $result['coupons'][$slot] = $coupon;
            if ($reason = $coupon->unusableReason($userId, $subtotal)) {
                $result['couponErrors'][$slot] = $reason;
                continue;
            }

            if ($slot === 'product') {
                $result['discount'] = $coupon->calculateDiscount($subtotal);
            } else {
                $result['shippingFee'] = $shippingFee - $coupon->calculateShippingDiscount($subtotal, $shippingFee);
            }
        }

        return $result;
    }

    // Tính tiền được giảm
    public function calculateDiscount(float $subtotal): float
    {
        // Mã freeship không trừ vào tiền sản phẩm
        if ($this->type === 'freeship') return 0;
        if ($subtotal < $this->min_order_value) return 0;

        $discount = $this->type === 'percent'
            ? $subtotal * ($this->value / 100)
            : (float) $this->value;

        // Nếu có giới hạn giảm tối đa
        if ($this->max_discount) {
            $discount = min($discount, (float) $this->max_discount);
        }

        // Không giảm quá tiền hàng
        return min($discount, $subtotal);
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

    // Số đơn (chưa hủy/hoàn) người dùng đã dùng coupon này
    public function usedByUser(int $userId): int
    {
        return \App\Models\Order::where('user_id', $userId)
            ->where(fn ($q) => $q->where('coupon_id', $this->id)->orWhere('shipping_coupon_id', $this->id))
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->count();
    }
}
