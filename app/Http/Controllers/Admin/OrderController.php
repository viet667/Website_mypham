<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('order_code', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items', 'payment', 'coupon']);
        return view('admin.orders.show', compact('order'));
    }

    // Cập nhật trạng thái đơn hàng
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipping,delivered,cancelled,refunded',
        ]);

        $voidStatuses = ['cancelled', 'refunded'];
        $wasVoid = in_array($order->status, $voidStatuses);
        $isVoid  = in_array($request->status, $voidStatuses);

        DB::transaction(function () use ($order, $request, $wasVoid, $isVoid) {
            $order->update(['status' => $request->status]);

            // Hủy/hoàn đơn có dùng voucher -> trả lại lượt dùng; mở lại đơn -> tính lại lượt
            $couponIds = array_filter([$order->coupon_id, $order->shipping_coupon_id]);
            if ($couponIds && $wasVoid !== $isVoid) {
                $isVoid
                    ? Coupon::whereIn('id', $couponIds)->where('uses_count', '>', 0)->decrement('uses_count')
                    : Coupon::whereIn('id', $couponIds)->increment('uses_count');
            }
        });

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }
}
