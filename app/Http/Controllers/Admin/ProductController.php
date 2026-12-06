<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage'])->latest();

        // Lọc theo danh mục
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Tìm kiếm theo tên
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $tags       = Tag::all();
        return view('admin.products.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|lt:price',
            'stock'       => 'required|numeric|min:0',
            'images'      => 'nullable|array',
            'images.*'    => 'image|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'name', 'sku', 'brand', 'origin',
            'short_description', 'description', 'how_to_use', 'ingredients',
            'price', 'sale_price', 'stock',
            'is_featured', 'is_flash_sale', 'is_active', 'flash_sale_ends_at',
        ]);

        $data['slug']           = Str::slug($request->name);
        $data['stock'] = (int) $request->stock;
        $data['price'] = (float) $request->price;
        $data['sale_price'] = $request->sale_price ? (float) $request->sale_price : null;
        $data['is_featured']    = $request->boolean('is_featured');
        $data['is_flash_sale']  = $request->boolean('is_flash_sale');
        $data['is_active']      = $request->boolean('is_active', true);

        $product = Product::create($data);

        // Gắn tags
        if ($request->tags) {
            $product->tags()->sync($request->tags);
        }

        // Upload nhiều ảnh
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'is_primary' => $i === 0, // ảnh đầu tiên là ảnh chính
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Thêm sản phẩm '. $product->name .' thành công!');
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $tags       = Tag::all();
        $product->load(['images', 'tags']);

        return view('admin.products.edit', compact('product', 'categories', 'tags'));
    }



    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'category_id'             => 'required|exists:categories,id',
            'price'                   => 'required|numeric|min:0',
            'sale_price'              => 'nullable|numeric|lt:price',
            'stock'                   => 'required|integer|min:0',
            'images'                  => 'nullable|array',
            'images.*'                => 'image|max:2048',
            'delete_image_ids'        => 'nullable|array',
            'delete_image_ids.*'      => 'integer',
            'primary_image_id'        => 'nullable|integer',
            'primary_new_image_index' => 'nullable|integer|min:0',
        ]);

        $data = $request->only([
            'category_id', 'name', 'sku', 'brand', 'origin',
            'short_description', 'description', 'how_to_use', 'ingredients',
            'price', 'sale_price', 'stock',
            'is_featured', 'is_flash_sale', 'is_active', 'flash_sale_ends_at',
        ]);

        $data['slug']          = Str::slug($request->name);
        $data['is_featured']   = $request->boolean('is_featured');
        $data['is_flash_sale'] = $request->boolean('is_flash_sale');
        $data['is_active']     = $request->boolean('is_active');

        $product->update($data);

        // Cập nhật tags
        $product->tags()->sync($request->input('tags', []));

        // 1. Xóa ảnh được đánh dấu
        $deleteImageIds = $request->input('delete_image_ids', []);

        if (!empty($deleteImageIds)) {
            $imagesToDelete = $product->images()
                ->whereIn('id', $deleteImageIds)
                ->get();

            foreach ($imagesToDelete as $image) {
                if ($image->image_url) {
                    Storage::disk('public')->delete($image->image_url);
                }

                $image->delete();
            }
        }

        // 2. Upload ảnh mới
        $uploadedImages = [];

        if ($request->hasFile('images')) {
            $nextOrder = ($product->images()->max('sort_order') ?? -1) + 1;

            foreach ($request->file('images') as $i => $file) {
                $path = $file->store('products', 'public');

                $uploadedImages[$i] = ProductImage::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'is_primary' => false,
                    'sort_order' => $nextOrder + $i,
                ]);
            }
        }

        // 3. Xác định ảnh chính
        $primaryImage = null;

        // Ưu tiên ảnh cũ được người dùng chọn
        if ($request->filled('primary_image_id')) {
            $primaryImage = $product->images()
                ->where('id', $request->primary_image_id)
                ->first();
        }

        // Nếu người dùng chọn ảnh mới làm ảnh chính
        if (
            !$primaryImage &&
            $request->filled('primary_new_image_index')
        ) {
            $index = (int) $request->primary_new_image_index;
            $primaryImage = $uploadedImages[$index] ?? null;
        }

        // Nếu không chọn ảnh, giữ ảnh chính cũ nếu còn
        if (!$primaryImage) {
            $primaryImage = $product->images()
                ->where('is_primary', true)
                ->first();
        }

        // Nếu dữ liệu cũ chưa có ảnh chính, lấy ảnh đầu tiên
        if (!$primaryImage) {
            $primaryImage = $product->images()
                ->orderBy('sort_order')
                ->first();
        }

        // Đảm bảo chỉ có một ảnh chính
        if ($primaryImage) {
            $product->images()->update(['is_primary' => false]);

            $primaryImage->update(['is_primary' => true]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm ' . $product->name . ' thành công!');
    }



    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
                         ->with('success', 'Xóa sản phẩm '. $product->name .' thành công!');
    }
}
