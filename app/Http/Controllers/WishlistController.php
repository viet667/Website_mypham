<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // Toggle thêm/xóa yêu thích
    public function toggle(Product $product)
    {
        $existing = Wishlist::where('user_id', auth()->id())
                            ->where('product_id', $product->id)
                            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            Wishlist::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
            ]);
            $added = true;
        }

        return response()->json([
            'success' => true,
            'added'   => $added,
            'message' => $added ? 'Đã thêm vào yêu thích!' : 'Đã xóa khỏi yêu thích!',
        ]);
    }

    // Trang danh sách yêu thích
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
            ->with(['product.primaryImage'])
            ->latest()
            ->paginate(12);

        return view('account.wishlist', compact('wishlists'));
    }
}
