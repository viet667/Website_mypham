@extends('admin.layouts.app')
@section('title', 'Bình luận blog')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-500 text-sm">Tổng {{ $comments->total() }} bình luận</p>
        <a href="{{ route('admin.blogs.index') }}"
            class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition flex items-center gap-2">
            <i class="fas fa-newspaper"></i> Quản lý bài viết
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <th class="px-6 py-3 text-left">Người bình luận</th>
                    <th class="px-6 py-3 text-left">Nội dung</th>
                    <th class="px-6 py-3 text-left">Bài viết</th>
                    <th class="px-6 py-3 text-center">Trạng thái</th>
                    <th class="px-6 py-3 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($comments as $comment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3">
                            @if ($comment->user)
                                <p class="font-medium text-gray-900">{{ $comment->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $comment->user->email }}</p>
                            @else
                                <span class="text-gray-400">Khách</span>
                            @endif
                            <p class="text-xs text-gray-400 mt-0.5">{{ $comment->created_at?->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600 max-w-md">
                            <p class="line-clamp-3">{{ $comment->content }}</p>
                        </td>
                        <td class="px-6 py-3">
                            @if ($comment->blog)
                                <a href="{{ route('blogs.show', $comment->blog->slug) }}" target="_blank"
                                    class="text-pink-600 hover:underline text-xs line-clamp-2">{{ $comment->blog->title }}</a>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($comment->is_approved)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Đã
                                    duyệt</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full font-medium">Chờ
                                    duyệt</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.comments.toggle', $comment) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit"
                                        class="{{ $comment->is_approved ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} text-xs px-2 py-1 rounded transition">
                                        <i class="fas {{ $comment->is_approved ? 'fa-eye-slash' : 'fa-check' }}"></i>
                                        {{ $comment->is_approved ? 'Ẩn' : 'Duyệt' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
                                    onsubmit="return confirm('Xóa bình luận này?')">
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
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">Chưa có bình luận nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($comments->hasPages())
        <div class="mt-4">
            {{ $comments->links() }}
        </div>
    @endif
@endsection
