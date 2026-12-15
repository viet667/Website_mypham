<?php

namespace App\Http\Controllers;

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

        $couponCode = session('coupon_code');
        $discount   = session('coupon_discount', 0);
        $shippingFee = $subtotal >= 500000 ? 0 : 30000;
        if ($couponCode && $coupon = \App\Models\Coupon::where('code', $couponCode)->first()) {
            $shippingFee -= $coupon->calculateShippingDiscount($subtotal, $shippingFee);
        }
        $total      = $subtotal - $discount + $shippingFee;

        return view('cart.index', compact(
            'items', 'subtotal', 'discount',
            'shippingFee', 'total', 'couponCode'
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
