@extends('admin.layouts.app')
@section('title', 'Danh mục')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500 text-sm">Tổng {{ $categories->total() }} danh mục</p>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Thêm danh mục
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-6 py-3 text-left">Tên danh mục</th>
                <th class="px-6 py-3 text-left">Danh mục cha</th>
                <th class="px-6 py-3 text-left">Slug</th>
                <th class="px-6 py-3 text-center">Thứ tự</th>
                <th class="px-6 py-3 text-center">Trạng thái</th>
                <th class="px-6 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-3 font-medium text-gray-900">
                    {{ $category->parent ? '↳ ' : '' }}{{ $category->name }}
                </td>
                <td class="px-6 py-3 text-gray-500">
                    {{ $category->parent?->name ?? '—' }}
                </td>
                <td class="px-6 py-3 text-gray-400 font-mono text-xs">{{ $category->slug }}</td>
                <td class="px-6 py-3 text-center text-gray-500">{{ $category->sort_order }}</td>
                <td class="px-6 py-3 text-center">
                    @if($category->is_active)
                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">Hiện</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs font-medium px-2 py-1 rounded-full">Ẩn</span>
                    @endif
                </td>
                <td class="px-6 py-3">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="text-blue-600 hover:text-blue-700 px-2 py-1 text-xs bg-blue-50 rounded hover:bg-blue-100 transition">
                            <i class="fas fa-pen"></i> Sửa
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Xóa danh mục này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:text-red-700 px-2 py-1 text-xs bg-red-50 rounded hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                    <i class="fas fa-tags text-3xl mb-2 block"></i>
                    Chưa có danh mục nào
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-50">
        {{ $categories->links() }}
    </div>
</div>

@endsection
