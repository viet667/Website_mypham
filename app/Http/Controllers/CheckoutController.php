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

        ['coupons' => $coupons, 'couponErrors' => $couponErrors, 'discount' => $discount, 'shippingFee' => $shippingFee]
            = Coupon::summaryForCart(auth()->id(), $subtotal);

        // Có voucher đang chọn không còn dùng được -> quay về giỏ để chọn lại, tránh khách tưởng vẫn được giảm
        if ($couponErrors) {
            $slot = array_key_first($couponErrors);
            return redirect()->route('cart.index')->with('error',
                (isset($coupons[$slot]) ? "Voucher {$coupons[$slot]->code}: " : '') . $couponErrors[$slot]);
        }

        $total = $subtotal - $discount + $shippingFee;

        // Địa chỉ mặc định của user
        $defaultAddress = auth()->user()->default_address;

        return view('checkout.index', compact(
            'items', 'subtotal', 'discount',
            'shippingFee', 'total', 'defaultAddress', 'coupons'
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

            // Áp dụng voucher: tối đa 1 voucher giảm giá + 1 voucher freeship
            $discount    = 0;
            $shippingFee = Coupon::baseShippingFee($subtotal);
            $couponIds   = ['product' => null, 'shipping' => null];

            foreach (Coupon::SESSION_KEYS as $slot => $key) {
                $code = session($key);
                if (!$code) continue;

                // Khóa dòng coupon trong transaction: người đặt sau phải chờ người đặt trước xong
                $coupon = Coupon::where('code', $code)->lockForUpdate()->first();

                if (!$coupon || $coupon->slot() !== $slot) {
                    session()->forget($key);
                    throw new \Exception("Voucher {$code} không còn hợp lệ, vui lòng chọn voucher khác");
                }

                // Kiểm tra lại toàn bộ (đã nhận chưa, hết hạn, hết lượt, dùng hết lượt cá nhân, đơn tối thiểu...)
                // vì voucher có thể đã thay đổi kể từ lúc khách chọn ở giỏ hàng
                if ($reason = $coupon->unusableReason(auth()->id(), $subtotal)) {
                    throw new \Exception("Voucher {$coupon->code}: {$reason}");
                }

                if ($slot === 'product') {
                    $discount = $coupon->calculateDiscount($subtotal);
                } else {
                    $shippingFee -= $coupon->calculateShippingDiscount($subtotal, $shippingFee);
                }
                $couponIds[$slot] = $coupon->id;
                $coupon->increment('uses_count');
            }

            $total           = $subtotal - $discount + $shippingFee;
            $receiverAddress = $request->address_detail . ', ' . $request->ward . ', ' . $request->district . ', ' . $request->province;

            // Tạo đơn hàng
            $order = Order::create([
                'user_id'          => auth()->id(),
                'coupon_id'          => $couponIds['product'],
                'shipping_coupon_id' => $couponIds['shipping'],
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
            session()->forget('cart');
            Coupon::forgetSelected();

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
