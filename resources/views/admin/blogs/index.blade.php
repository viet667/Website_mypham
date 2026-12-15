@extends('admin.layouts.app')
@section('title', 'Blog')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Tổng {{ $blogs->total() }} bài viết</p>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.comments.index') }}"
           class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition flex items-center gap-2">
            <i class="fas fa-comments"></i> Bình luận
        </a>
        <a href="{{ route('admin.blogs.create') }}"
           class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm bài viết
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-6 py-3 text-left">Tiêu đề</th>
                <th class="px-6 py-3 text-center">Lượt xem</th>
                <th class="px-6 py-3 text-center">Trạng thái</th>
                <th class="px-6 py-3 text-left">Ngày đăng</th>
                <th class="px-6 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($blogs as $blog)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-3">
                    <p class="font-medium text-gray-900 line-clamp-1">{{ $blog->title }}</p>
                    @if($blog->excerpt)
                        <p class="text-gray-400 text-xs mt-0.5 line-clamp-1">{{ $blog->excerpt }}</p>
                    @endif
                </td>
                <td class="px-6 py-3 text-center text-gray-600">{{ number_format($blog->view_count) }}</td>
                <td class="px-6 py-3 text-center">
                    @if($blog->is_published)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Đã đăng</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full font-medium">Nháp</span>
                    @endif
                </td>
                <td class="px-6 py-3 text-gray-500 text-xs">
                    {{ $blog->published_at?->format('d/m/Y') ?? '—' }}
                </td>
                <td class="px-6 py-3">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.blogs.edit', $blog) }}"
                           class="text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">
                            <i class="fas fa-pen"></i> Sửa
                        </a>
                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST"
                              onsubmit="return confirm('Xóa bài viết này?')">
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
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Chưa có bài viết nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
