<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Danh sách
    public function index()
    {
        $categories = Category::with('parent')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    // Form tạo mới
    public function create()
    {
        // Chỉ lấy danh mục cấp 1 để chọn làm cha
        $parents = Category::root()->active()->orderBy('sort_order')->get();
        return view('admin.categories.create', compact('parents'));
    }

    // Lưu mới
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'parent_id'  => 'nullable|exists:categories,id',
            'sort_order' => 'integer',
            'image'      => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'parent_id', 'description', 'sort_order', 'is_active']);
        $data['slug']      = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active', true);

        // Upload ảnh nếu có
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Thêm danh mục thành công!');
    }

    // Form chỉnh sửa
    public function edit(Category $category)
    {
        $parents = Category::root()
            ->where('id', '!=', $category->id) // không cho chọn chính nó làm cha
            ->active()
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    // Lưu chỉnh sửa
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'image'     => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'parent_id', 'description', 'sort_order']);
        $data['slug']      = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Cập nhật danh mục thành công!');
    }

    // Xóa
    public function destroy(Category $category)
    {
        // Kiểm tra còn sản phẩm không
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Danh mục này còn sản phẩm, không thể xóa!');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Xóa danh mục thành công!');
    }
}
