<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Lấy giỏ hàng từ session
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    // Trang giỏ hàng
    public function index()
    {
        $cart     = $this->getCart();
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

        $userId = auth()->id();

        // Tính giảm giá theo voucher đang chọn (luôn tính lại theo giỏ hiện tại)
        ['coupons' => $coupons, 'couponErrors' => $couponErrors, 'discount' => $discount, 'shippingFee' => $shippingFee]
            = Coupon::summaryForCart($userId, $subtotal);
        $total = $subtotal - $discount + $shippingFee;

        $selectedIds = collect($coupons)->pluck('id')->all();

        // Ví voucher: các voucher đã nhận kèm lý do không dùng được (nếu có), chia theo loại
        $myCoupons = ['product' => collect(), 'shipping' => collect()];
        if ($userId) {
            $myCoupons = auth()->user()->claimedCoupons()->get()
                ->each(fn ($c) => $c->reason = $c->unusableReason($userId, $subtotal))
                // Ẩn voucher đã hết hạn/ngừng/dùng hết lượt, trừ voucher đang chọn
                ->filter(fn ($c) => in_array($c->id, $selectedIds)
                    || !in_array($c->reason, ['Voucher đã ngừng áp dụng', 'Voucher đã hết hạn', 'Bạn đã dùng hết lượt của voucher này']))
                ->sortBy(fn ($c) => [$c->reason ? 1 : 0, $c->min_order_value])
                ->groupBy(fn ($c) => $c->slot())
                ->union($myCoupons);
        }

        return view('cart.index', compact(
            'items', 'subtotal', 'discount',
            'shippingFee', 'total', 'coupons', 'couponErrors', 'selectedIds', 'myCoupons'
        ));
    }

    // Thêm vào giỏ
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm đã hết hàng',
            ]);
        }

        $cart = $this->getCart();
        $qty  = $request->quantity ?? 1;

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $qty;

            if ($newQty > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Số lượng vượt quá tồn kho',
                ]);
            }

            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = ['quantity' => $qty];
        }

        $this->saveCart($cart);

        return response()->json([
            'success' => true,
            'message' => "Đã thêm sản phẩm {$product->name} vào giỏ hàng!",
            'count'   => count($cart),
        ]);
    }

    // Cập nhật số lượng
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        $cart = $this->getCart();

        if (isset($cart[$id])) {
            $product = Product::find($id);
            if ($product && $request->quantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không đủ hàng tồn kho',
                ]);
            }
            $cart[$id]['quantity'] = $request->quantity;
            $this->saveCart($cart);
        }

        return response()->json(['success' => true]);
    }

    // Xóa 1 sản phẩm
    public function remove($id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);

        return response()->json(['success' => true]);
    }

    // Đếm số lượng sản phẩm trong giỏ
    public function count()
    {
        return response()->json(['count' => count($this->getCart())]);
    }
}
