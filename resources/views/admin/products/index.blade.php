@extends('admin.layouts.app')
@section('title', 'Sản phẩm')

@section('content')

{{-- Bộ lọc + Tìm kiếm --}}
<form method="GET" class="flex gap-3 mb-6 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Tìm theo tên sản phẩm..."
           class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400 w-64">
    <select name="category_id"
            class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400">
        <option value="">Tất cả danh mục</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    <button type="submit"
            class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">
        <i class="fas fa-search mr-1"></i> Lọc
    </button>
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 px-4 py-2 text-sm hover:text-gray-700">
        Xóa bộ lọc
    </a>
    <a href="{{ route('admin.products.create') }}"
       class="ml-auto bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Thêm sản phẩm
    </a>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-4 py-3 text-left">Sản phẩm</th>
                <th class="px-4 py-3 text-left">Danh mục</th>
                <th class="px-4 py-3 text-right">Giá</th>
                <th class="px-4 py-3 text-center">Tồn kho</th>
                <th class="px-4 py-3 text-center">Đã bán</th>
                <th class="px-4 py-3 text-center">Nổi bật</th>
                <th class="px-4 py-3 text-center">Trạng thái</th>
                <th class="px-4 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        {{-- Ảnh thumbnail --}}
                        <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                            @if($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_url) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 line-clamp-1">{{ $product->name }}</p>
                            <p class="text-gray-400 text-xs">{{ $product->brand }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                <td class="px-4 py-3 text-right">
                    <p class="font-medium text-pink-600">{{ number_format($product->sale_price ?? $product->price) }}đ</p>
                    @if($product->sale_price)
                        <p class="text-gray-400 text-xs line-through">{{ number_format($product->price) }}đ</p>
                    @endif
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="{{ $product->stock <= 10 ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center text-gray-600">{{ number_format($product->sold_count) }}</td>
                <td class="px-4 py-3 text-center">
                    @if($product->is_featured)
                        <i class="fas fa-star text-yellow-400"></i>
                    @else
                        <i class="far fa-star text-gray-300"></i>
                    @endif
                </td>
                <td class="px-4 py-3 text-center">
                    @if($product->is_active)
                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">Hiện</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded-full">Ẩn</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">
                            <i class="fas fa-pen"></i> Sửa
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Xóa sản phẩm này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 text-xs bg-red-50 px-2 py-1 rounded hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                    <i class="fas fa-box-open text-3xl mb-2 block"></i>
                    Chưa có sản phẩm nào
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-50">
        {{ $products->links() }}
    </div>
</div>

@endsection
