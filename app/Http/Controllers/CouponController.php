<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn',
            ]);
        }

        // Tính subtotal hiện tại từ giỏ hàng
        $cart     = session('cart', []);
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = \App\Models\Product::find($id);
            if ($product) {
                $subtotal += ($product->sale_price ?? $product->price) * $item['quantity'];
            }
        }

        if ($subtotal < $coupon->min_order_value) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format($coupon->min_order_value) . 'đ để dùng mã này',
            ]);
        }

        $discount = $coupon->calculateDiscount($subtotal);

        // Lưu vào session
        session([
            'coupon_code'     => $coupon->code,
            'coupon_discount' => $discount,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Áp dụng mã thành công!',
            'discount' => $discount,
        ]);
    }
}
