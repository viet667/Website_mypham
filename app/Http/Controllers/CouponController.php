<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // Chọn 1 voucher đã nhận để áp vào giỏ hàng
    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();
        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Voucher không tồn tại']);
        }

        $subtotal = $this->cartSubtotal();
        if ($subtotal <= 0) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng đang trống']);
        }

        if ($reason = $coupon->unusableReason(auth()->id(), $subtotal)) {
            return response()->json(['success' => false, 'message' => $reason]);
        }

        // Chỉ thay voucher cùng loại: chọn freeship không bỏ voucher giảm giá và ngược lại.
        // Chỉ lưu mã; số tiền giảm luôn được tính lại theo giỏ hiện tại.
        $replaced = session($coupon->sessionKey());
        session([$coupon->sessionKey() => $coupon->code]);
        session()->forget('coupon_discount');

        $message = 'Đã áp dụng voucher ' . $coupon->code;
        if ($replaced && $replaced !== $coupon->code) {
            $message .= " (thay cho {$replaced})";
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    // Bỏ chọn 1 voucher (theo mã), không gửi mã thì bỏ tất cả
    public function remove(Request $request)
    {
        $code = strtoupper((string) $request->input('code'));

        if ($code === '') {
            Coupon::forgetSelected();
        } else {
            foreach (Coupon::SESSION_KEYS as $key) {
                if (session($key) === $code) session()->forget($key);
            }
        }

        return response()->json(['success' => true, 'message' => 'Đã bỏ chọn voucher']);
    }

    private function cartSubtotal(): float
    {
        $subtotal = 0;
        foreach (session('cart', []) as $id => $item) {
            if ($product = Product::find($id)) {
                $subtotal += ($product->sale_price ?? $product->price) * $item['quantity'];
            }
        }
        return $subtotal;
    }
}
