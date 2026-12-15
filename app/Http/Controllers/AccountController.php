<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use App\Models\Order;
use App\Models\Review;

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

        // Các sản phẩm trong đơn mà user đã đánh giá
        $reviewedProductIds = Review::where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->pluck('product_id')
            ->all();

        return view('account.order-detail', compact('order', 'reviewedProductIds'));
    }

    // Trang form đánh giá sản phẩm trong đơn hàng
    public function reviewForm($code)
    {
        $order = Order::with('items')
            ->where('user_id', auth()->id())
            ->where('order_code', $code)
            ->firstOrFail();

        if ($order->status !== 'delivered') {
            return redirect()->route('account.orders.detail', $code)
                             ->with('error', 'Chỉ có thể đánh giá khi đơn hàng đã giao thành công.');
        }

        $reviewedProductIds = Review::where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->pluck('product_id')
            ->all();

        return view('account.review', compact('order', 'reviewedProductIds'));
    }

    // Lưu đánh giá (tự hiển thị ngay, mỗi acc chỉ đánh giá 1 lần / 1 sản phẩm)
    public function submitReview(Request $request, $code)
    {
        $order = Order::with('items')
            ->where('user_id', auth()->id())
            ->where('order_code', $code)
            ->firstOrFail();

        if ($order->status !== 'delivered') {
            return redirect()->route('account.orders.detail', $code)
                             ->with('error', 'Chỉ có thể đánh giá khi đơn hàng đã giao thành công.');
        }

        $data = $request->validate([
            'product_id' => 'required|integer',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá',
            'rating.min'      => 'Đánh giá tối thiểu 1 sao',
            'rating.max'      => 'Đánh giá tối đa 5 sao',
            'comment.max'     => 'Nhận xét tối đa 1000 ký tự',
        ]);

        // Sản phẩm phải thuộc đơn hàng này
        $inOrder = $order->items->contains('product_id', (int) $data['product_id']);
        if (!$inOrder) {
            return back()->with('error', 'Sản phẩm không thuộc đơn hàng này.');
        }

        // Mỗi account chỉ đánh giá 1 lần cho 1 sản phẩm
        if (Review::existsForUser(auth()->id(), (int) $data['product_id'])) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }

        try {
            Review::create([
                'user_id'     => auth()->id(),
                'product_id'  => (int) $data['product_id'],
                'order_id'    => $order->id,
                'rating'      => (int) $data['rating'],
                'comment'     => isset($data['comment']) ? trim($data['comment']) : null,
                'is_approved' => true,
            ]);
        } catch (QueryException $e) {
            // Chống trường hợp gửi trùng cùng lúc (unique index user_id+product_id+order_id)
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }

        return redirect()->route('account.orders.detail', $code)
                         ->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }
}
