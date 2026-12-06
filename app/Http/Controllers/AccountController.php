<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;

class AccountController extends Controller
{
    // Trang tài khoản
    public function index()
    {
        $user         = auth()->user();
        $recentOrders = Order::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('account.index', compact('user', 'recentOrders'));
    }

    // Cập nhật thông tin
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // Đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'password.min'              => 'Mật khẩu mới ít nhất 6 ký tự',
            'password.confirmed'        => 'Mật khẩu xác nhận không khớp',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    // Danh sách đơn hàng
    public function orders(Request $request)
    {
        $query = Order::where('user_id', auth()->id())->latest();

        // Lọc theo trạng thái
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('account.orders', compact('orders'));
    }

    // Chi tiết đơn hàng
    public function orderDetail($code)
    {
        $order = Order::with(['items', 'payment'])
            ->where('user_id', auth()->id())
            ->where('order_code', $code)
            ->firstOrFail();

        return view('account.order-detail', compact('order'));
    }
}
