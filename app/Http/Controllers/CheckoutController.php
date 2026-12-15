<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        // Nếu giỏ trống thì về trang giỏ hàng
        if (empty($cart)) {
            return redirect()->route('cart.index')
                             ->with('error', 'Giỏ hàng trống!');
        }

        // Tính toán giỏ hàng
        $items    = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::with('primaryImage')->find($id);
            if ($product) {
                $price      = $product->sale_price ?? $product->price;
                $totalPrice = $price * $item['quantity'];
                $subtotal  += $totalPrice;
                $items[]    = [
                    'product'     => $product,
                    'quantity'    => $item['quantity'],
                    'price'       => $price,
                    'total_price' => $totalPrice,
                ];
            }
        }

        $discount    = session('coupon_discount', 0);
        $shippingFee = $subtotal >= 500000 ? 0 : 30000;
        if (($couponCode = session('coupon_code')) && $coupon = Coupon::where('code', $couponCode)->first()) {
            $shippingFee -= $coupon->calculateShippingDiscount($subtotal, $shippingFee);
        }
        $total       = $subtotal - $discount + $shippingFee;

        // Địa chỉ mặc định của user
        $defaultAddress = auth()->user()->default_address;

        return view('checkout.index', compact(
            'items', 'subtotal', 'discount',
            'shippingFee', 'total', 'defaultAddress'
        ));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'receiver_name'  => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:20',
            'province'       => 'required|string',
            'district'       => 'required|string',
            'ward'           => 'required|string',
            'address_detail' => 'required|string',
            'payment_method' => 'required|in:cod,bank_transfer,momo,vnpay',
        ], [
            'receiver_name.required'  => 'Vui lòng nhập họ tên',
            'receiver_phone.required' => 'Vui lòng nhập số điện thoại',
            'province.required'       => 'Vui lòng chọn tỉnh/thành',
            'district.required'       => 'Vui lòng chọn quận/huyện',
            'ward.required'           => 'Vui lòng chọn phường/xã',
            'address_detail.required' => 'Vui lòng nhập địa chỉ cụ thể',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        DB::beginTransaction();
        try {
            // Tính toán
            $subtotal = 0;
            $items    = [];

            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->find($id);
                if (!$product) {
                    throw new \Exception('Có sản phẩm trong giỏ không còn tồn tại');
                }
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Sản phẩm '{$product->name}' không đủ số lượng");
                }
                $price     = $product->sale_price ?? $product->price;
                $subtotal += $price * $item['quantity'];
                $items[]   = compact('product', 'item', 'price');
            }

            // Áp dụng coupon nếu có
            $discount   = 0;
            $couponId   = null;
            $coupon     = null;
            $couponCode = session('coupon_code');

            if ($couponCode) {
                // Khóa dòng coupon trong transaction: người đặt sau phải chờ người đặt trước xong
                $coupon = Coupon::where('code', $couponCode)->lockForUpdate()->first();

                if ($coupon) {
                    if (!$coupon->isValid()) {
                        throw new \Exception('Mã giảm giá đã hết hạn hoặc hết lượt sử dụng');
                    }
                    if ($coupon->usedByUser(auth()->id()) >= $coupon->per_user_limit) {
                        throw new \Exception('Bạn đã dùng hết số lần cho phép của mã này');
                    }
                    if ($subtotal < $coupon->min_order_value) {
                        throw new \Exception('Đơn hàng chưa đạt giá trị tối thiểu của mã giảm giá');
                    }

                    $discount = $coupon->calculateDiscount($subtotal);
                    $couponId = $coupon->id;
                    $coupon->increment('uses_count');
                }
            }

            $shippingFee     = $subtotal >= 500000 ? 0 : 30000;
            if ($coupon) {
                $shippingFee -= $coupon->calculateShippingDiscount($subtotal, $shippingFee);
            }
            $total           = $subtotal - $discount + $shippingFee;
            $receiverAddress = $request->address_detail . ', ' . $request->ward . ', ' . $request->district . ', ' . $request->province;

            // Tạo đơn hàng
            $order = Order::create([
                'user_id'          => auth()->id(),
                'coupon_id'        => $couponId,
                'receiver_name'    => $request->receiver_name,
                'receiver_phone'   => $request->receiver_phone,
                'receiver_address' => $receiverAddress,
                'subtotal'         => $subtotal,
                'discount'         => $discount,
                'shipping_fee'     => $shippingFee,
                'total'            => $total,
                'payment_method'   => $request->payment_method,
                'note'             => $request->note,
                'status'           => 'pending',
            ]);

            // Tạo order items & trừ tồn kho
            foreach ($items as $i) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $i['product']->id,
                    'product_name'  => $i['product']->name,
                    'product_image' => $i['product']->primaryImage?->image_url,
                    'quantity'      => $i['item']['quantity'],
                    'unit_price'    => $i['price'],
                    'total_price'   => $i['price'] * $i['item']['quantity'],
                ]);

                // Trừ tồn kho, tăng đã bán
                $i['product']->decrement('stock', $i['item']['quantity']);
                $i['product']->increment('sold_count', $i['item']['quantity']);
            }

            // Tạo payment record
            Payment::create([
                'order_id' => $order->id,
                'method'   => $request->payment_method,
                'amount'   => $total,
                'status'   => $request->payment_method === 'cod' ? 'pending' : 'pending',
            ]);

            DB::commit();

            // Xóa giỏ hàng & coupon khỏi session
            session()->forget(['cart', 'coupon_code', 'coupon_discount']);

            return redirect()->route('checkout.success', $order->order_code);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function success($code)
    {
        $order = Order::with(['items', 'payment'])
            ->where('order_code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
