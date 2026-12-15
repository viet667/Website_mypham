@extends('admin.layouts.app')
@section('title', 'Đánh giá sản phẩm')

@section('content')

    {{-- ── THỐNG KÊ TỔNG QUAN ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

        {{-- Tổng số + điểm trung bình --}}
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-14 h-14 bg-yellow-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-star text-yellow-400 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-xs">Tổng số đánh giá</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalReviews) }}</p>
            </div>
            <div class="ml-auto text-right">
                <p class="text-gray-500 text-xs">Điểm trung bình</p>
                <p class="text-2xl font-bold text-pink-600">{{ $averageRating }}<span
                        class="text-sm text-gray-400 font-normal">/5</span></p>
            </div>
        </div>

        {{-- Phân bố theo số sao --}}
        <div class="bg-white rounded-xl shadow-sm p-5 lg:col-span-2">
            <p class="text-gray-500 text-xs mb-3">Phân bố theo số sao</p>
            <div class="space-y-1.5">
                @foreach ($ratingStats as $star => $stat)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-10 text-gray-600 font-medium flex items-center gap-1">
                            {{ $star }} <i class="fas fa-star text-yellow-400 text-[10px]"></i>
                        </span>
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-yellow-400 rounded-full transition-all"
                                style="width: {{ $stat['percent'] }}%"></div>
                        </div>
                        <span class="w-16 text-right text-gray-500">{{ $stat['count'] }} ({{ $stat['percent'] }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── BỘ LỌC ── --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Tìm theo khách hàng, sản phẩm, nhận xét..."
                class="flex-1 min-w-[220px] border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400">

            <select name="rating" onchange="this.form.submit()"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400">
                <option value="">Tất cả số sao</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }} sao</option>
                @endfor
            </select>

            <select name="sort" onchange="this.form.submit()"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Mới nhất</option>
                <option value="oldest" @selected(request('sort') === 'oldest')>Cũ nhất</option>
                <option value="rating_desc" @selected(request('sort') === 'rating_desc')>Sao cao → thấp</option>
                <option value="rating_asc" @selected(request('sort') === 'rating_asc')>Sao thấp → cao</option>
            </select>

            <button type="submit"
                class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition">
                <i class="fas fa-search mr-1"></i> Tìm
            </button>

            @if (request()->hasAny(['search', 'rating', 'sort']))
                <a href="{{ route('admin.reviews.index') }}" class="text-gray-500 text-sm hover:text-gray-700">Xóa bộ
                    lọc</a>
            @endif
        </form>
    </div>

    {{-- ── DANH SÁCH ── --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-50 flex items-center justify-between">
            <p class="text-gray-500 text-sm">Hiển thị {{ $reviews->total() }} đánh giá</p>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <th class="px-5 py-3 text-left">Khách hàng</th>
                    <th class="px-5 py-3 text-left">Sản phẩm</th>
                    <th class="px-5 py-3 text-center">Đánh giá</th>
                    <th class="px-5 py-3 text-left">Nhận xét</th>
                    <th class="px-5 py-3 text-left">Thời gian</th>
                    <th class="px-5 py-3 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50 transition align-top">
                        <td class="px-5 py-3">
                            @if ($review->user)
                                <p class="font-medium text-gray-900">{{ $review->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $review->user->email }}</p>
                            @else
                                <span class="text-gray-400">Tài khoản đã xóa</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 max-w-[200px]">
                            @if ($review->product)
                                <a href="{{ route('products.show', $review->product->slug) }}" target="_blank"
                                    class="text-pink-600 hover:underline line-clamp-2">{{ $review->product->name }}</a>
                            @else
                                <span class="text-gray-400">Sản phẩm đã xóa</span>
                            @endif
                            @if ($review->order)
                                <p class="text-xs text-gray-400 mt-0.5">Đơn #{{ $review->order->order_code }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex justify-center mb-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-yellow-400 text-xs"></i>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">{{ $review->rating }}/5</span>
                        </td>
                        <td class="px-5 py-3 text-gray-600 max-w-md">
                            @if ($review->comment)
                                <p class="line-clamp-3">{{ $review->comment }}</p>
                            @else
                                <span class="text-gray-300 text-xs">Không có nhận xét</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-gray-500 text-xs whitespace-nowrap">
                            {{ $review->created_at?->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-center">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                    onsubmit="return confirm('Xóa đánh giá này?')">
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
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">Chưa có đánh giá nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($reviews->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@endsection
