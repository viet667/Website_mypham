<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Banner hero slider
        $heroBanners = Banner::active()->hero()->get();

        // Banner khuyến mãi nhỏ
        $promoBanners = Banner::active()->promo()->limit(2)->get();

        // Flash sale còn hạn
        $flashSaleProducts = Product::active()
            ->flashSale()
            ->with(['primaryImage'])
            ->orderByDesc('sold_count')
            ->limit(8)
            ->get();

        // Thời gian kết thúc flash sale gần nhất
        $flashSaleEndsAt = $flashSaleProducts->min('flash_sale_ends_at');

        // Danh mục nổi bật (cấp 1)
        $featuredCategories = Category::root()
            ->active()
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        // Sản phẩm nổi bật
        $featuredProducts = Product::active()
            ->featured()
            ->with(['primaryImage'])
            ->orderByDesc('sold_count')
            ->limit(8)
            ->get();

        // Sản phẩm theo từng danh mục
        $categoriesWithProducts = Category::root()
            ->active()
            ->orderBy('sort_order')
            ->limit(5)
            ->get()
            ->map(function ($cat) {
                $cat->topProducts = Product::active()
                    ->where('category_id', $cat->id)
                    ->with(['primaryImage'])
                    ->orderByDesc('sold_count')
                    ->limit(4)
                    ->get();
                return $cat;
            });

        // Blog mới nhất
        $latestBlogs = Blog::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('home.index', compact(
            'heroBanners',
            'promoBanners',
            'flashSaleProducts',
            'flashSaleEndsAt',
            'featuredCategories',
            'featuredProducts',
            'categoriesWithProducts',
            'latestBlogs',
        ));
    }
}
