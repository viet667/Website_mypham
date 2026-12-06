<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Trang danh sách tất cả sản phẩm
    public function index(Request $request)
    {
        $query = Product::active()->with(['primaryImage', 'category']);

        // Lọc theo danh mục
        if ($request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Lọc theo thương hiệu
        if ($request->brand) {
            $query->where('brand', $request->brand);
        }

        // Lọc theo giá bán thực tế
        $effectivePrice = "CASE
            WHEN sale_price IS NOT NULL AND sale_price > 0
            THEN sale_price
            ELSE price
        END";
        
        switch ($request->input('price_range')) {
            case 'under_200':
                $query->whereRaw("$effectivePrice < ?", [200000]);
                break;

            case '200_500':
                $query->whereRaw("$effectivePrice >= ? AND $effectivePrice <= ?", [200000, 500000]);
                break;

            case '500_1000':
                $query->whereRaw("$effectivePrice >= ? AND $effectivePrice <= ?", [500000, 1000000]);
                break;

            case '1000_2000':
                $query->whereRaw("$effectivePrice >= ? AND $effectivePrice <= ?", [1000000, 2000000]);
                break;

            case 'above_2000':
                $query->whereRaw("$effectivePrice > ?", [2000000]);
                break;
        }

        // Sắp xếp
        match($request->sort) {
            'price_asc'   => $query->orderBy('price'),
            'price_desc'  => $query->orderByDesc('price'),
            'newest'      => $query->latest(),
            'bestseller'  => $query->orderByDesc('sold_count'),
            default       => $query->orderByDesc('is_featured')->orderByDesc('sold_count'),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::root()->active()->orderBy('sort_order')->get();

        // Lấy danh sách thương hiệu để filter
        $brands = Product::active()
            ->whereNotNull('brand')
            ->distinct()
            ->pluck('brand');

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    // Trang chi tiết sản phẩm
    public function show($slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['images', 'category', 'tags', 'reviews.user'])
            ->firstOrFail();

        // Tăng lượt xem
        $product->increment('view_count');

        // Sản phẩm liên quan (cùng danh mục)
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage'])
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    // Trang flash sale
    public function flashSale()
    {
        $products = Product::active()
            ->flashSale()
            ->with(['primaryImage'])
            ->orderByDesc('sold_count')
            ->paginate(12);

        return view('products.flash-sale', compact('products'));
    }

    // Tìm kiếm
    public function search(Request $request)
    {
        $q = $request->q;

        $products = Product::active()
            ->with(['primaryImage', 'category'])
            ->where(function($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                      ->orWhere('brand', 'like', "%$q%")
                      ->orWhere('short_description', 'like', "%$q%");
            })
            ->paginate(12)
            ->withQueryString();

        return view('products.search', compact('products', 'q'));
    }
}
