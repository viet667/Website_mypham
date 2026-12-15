<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'            => 'required|string|unique:coupons,code',
            'type'            => 'required|in:percent,fixed,freeship',
            'value'           => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'uses_limit'      => 'nullable|integer|min:1',
            'expires_at'      => 'nullable|date',
        ]);

        Coupon::create([
            'code'            => strtoupper($request->code),
            'description'     => $request->description,
            'type'            => $request->type,
            'value'           => $request->value,
            'min_order_value' => $request->min_order_value ?? 0,
            'max_discount'    => $request->max_discount,
            'uses_limit'      => $request->uses_limit,
            'per_user_limit'  => $request->per_user_limit ?? 1,
            'is_active'       => $request->boolean('is_active', true),
            'is_public'       => $request->boolean('is_public'),
            'expires_at'      => $request->expires_at,
        ]);

        return redirect()->route('admin.coupons.index')
                         ->with('success', 'Thêm mã giảm giá thành công!');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'type'  => 'required|in:percent,fixed,freeship',
            'value' => 'required|numeric|min:0',
        ]);

        $coupon->update([
            'description'     => $request->description,
            'type'            => $request->type,
            'value'           => $request->value,
            'min_order_value' => $request->min_order_value ?? 0,
            'max_discount'    => $request->max_discount,
            'uses_limit'      => $request->uses_limit,
            'per_user_limit'  => $request->per_user_limit ?? 1,
            'is_active'       => $request->boolean('is_active'),
            'is_public'       => $request->boolean('is_public'),
            'expires_at'      => $request->expires_at,
        ]);

        return redirect()->route('admin.coupons.index')
                         ->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'Xóa mã giảm giá thành công!');
    }
}
