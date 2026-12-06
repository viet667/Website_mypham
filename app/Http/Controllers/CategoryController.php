<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Nếu là danh mục cha thì lấy sản phẩm của cả danh mục con
        $categoryIds = [$category->id];
        if ($category->children->isNotEmpty()) {
            $categoryIds = array_merge(
                $categoryIds,
                $category->children->pluck('id')->toArray()
            );
        }

        $query = Product::active()
            ->whereIn('category_id', $categoryIds)
            ->with(['primaryImage']);

        // Sắp xếp
        match($request->sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest'     => $query->latest(),
            'bestseller' => $query->orderByDesc('sold_count'),
            default      => $query->orderByDesc('sold_count'),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('products.category', compact('category', 'products'));
    }
}
