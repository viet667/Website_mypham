<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    // Trang danh sách voucher (ai cũng xem được, phải đăng nhập mới nhận)
    public function index(Request $request)
    {
        $userId = auth()->id();
        $tab    = $userId && $request->tab === 'da-nhan' ? 'da-nhan' : 'tat-ca';

        $claimedIds = $userId
            ? DB::table('coupon_user')->where('user_id', $userId)->pluck('coupon_id')->all()
            : [];

        // Tab "Đã nhận": hiện cả voucher đã hết hạn/ngừng để người dùng biết vì sao không dùng được
        $coupons = $tab === 'da-nhan'
            ? Coupon::whereIn('id', $claimedIds)->get()
            : Coupon::available()->get();

        // Số lần mỗi voucher đã được user này dùng (đơn chưa hủy/hoàn)
        // (voucher giảm giá lưu ở coupon_id, voucher freeship lưu ở shipping_coupon_id)
        $usedCounts = [];
        if ($userId) {
            $orders = Order::where('user_id', $userId)
                ->whereNotIn('status', ['cancelled', 'refunded'])
                ->where(fn ($q) => $q->whereNotNull('coupon_id')->orWhereNotNull('shipping_coupon_id'))
                ->get(['coupon_id', 'shipping_coupon_id']);
            foreach ($orders as $o) {
                foreach (array_filter([$o->coupon_id, $o->shipping_coupon_id]) as $id) {
                    $usedCounts[$id] = ($usedCounts[$id] ?? 0) + 1;
                }
            }
        }

        foreach ($coupons as $coupon) {
            $claimed = in_array($coupon->id, $claimedIds);
            $usedUp  = ($usedCounts[$coupon->id] ?? 0) >= $coupon->per_user_limit;

            $coupon->status = match (true) {
                !$coupon->is_active, $coupon->isExpired() => 'expired',
                $claimed && $usedUp       => 'used',
                $coupon->isExhausted()    => 'exhausted',
                $claimed                  => 'claimed',
                default                   => 'available',
            };
        }

        // Còn dùng được lên trước, sắp hết hạn lên trước
        $order   = ['claimed' => 0, 'available' => 1, 'used' => 2, 'exhausted' => 3, 'expired' => 4];
        $coupons = $coupons->sortBy([
            fn ($a, $b) => $order[$a->status] <=> $order[$b->status],
            fn ($a, $b) => ($a->expires_at?->timestamp ?? PHP_INT_MAX) <=> ($b->expires_at?->timestamp ?? PHP_INT_MAX),
        ])->values();

        return view('vouchers.index', compact('coupons', 'tab', 'claimedIds'));
    }

    // Nhận voucher
    public function claim(Coupon $coupon)
    {
        $userId = auth()->id();

        if (!$coupon->is_active || $coupon->isExpired()) {
            return response()->json(['success' => false, 'message' => 'Voucher đã hết hạn hoặc ngừng áp dụng']);
        }
        if ($coupon->isExhausted()) {
            return response()->json(['success' => false, 'message' => 'Voucher đã hết lượt sử dụng']);
        }

        // insertOrIgnore + unique key: bấm nhiều lần / 2 tab cùng lúc cũng chỉ nhận 1 lần
        $inserted = DB::table('coupon_user')->insertOrIgnore([
            'coupon_id'  => $coupon->id,
            'user_id'    => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$inserted) {
            return response()->json(['success' => false, 'message' => 'Bạn đã nhận voucher này rồi']);
        }

        return response()->json(['success' => true, 'message' => 'Nhận voucher ' . $coupon->code . ' thành công!']);
    }
}
