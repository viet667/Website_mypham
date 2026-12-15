<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    // Mã tặng khi đăng ký nhận tin
    const WELCOME_COUPON = 'BEAUTE';

    protected $fillable = ['email', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Mã quà tặng nếu còn dùng được (đang bật, chưa hết hạn, còn lượt)
    public static function welcomeCoupon(): ?Coupon
    {
        $coupon = Coupon::where('code', self::WELCOME_COUPON)->first();

        return $coupon && $coupon->isValid() ? $coupon : null;
    }

    /**
     * Tặng mã vào ví voucher của user nếu email của user đã đăng ký nhận tin.
     * Gọi khi user vừa đăng ký tài khoản.
     */
    public static function grantWelcomeCouponIfSubscribed(User $user): ?Coupon
    {
        if (!self::where('email', $user->email)->where('is_active', true)->exists()) {
            return null;
        }

        $coupon = self::welcomeCoupon();

        return $coupon && $coupon->grantTo($user->id) ? $coupon : null;
    }
}
