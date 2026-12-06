@extends('layouts.app')
@section('title', 'Blog Làm Đẹp')

@section('content')
<div class="container mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Blog Làm Đẹp</h1>
        <p class="text-gray-500">Tips & tricks chăm sóc da từ chuyên gia</p>
    </div>

    @if($blogs->isNotEmpty())
        {{-- Bài đầu tiên to hơn --}}
        @php $first = $blogs->first(); @endphp
        <a href="{{ route('blogs.show', $first->slug) }}"
           class="group block bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 mb-8">
            <div class="md:flex">
                <div class="md:w-1/2 overflow-hidden" style="height: 280px">
                    @if($first->thumbnail)
                        <img src="{{ asset('storage/' . $first->thumbnail) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center">
                            <i class="fas fa-newspaper text-pink-300 text-5xl"></i>
                        </div>
                    @endif
                </div>
                <div class="md:w-1/2 p-8 flex flex-col justify-center">
                    <p class="text-pink-600 text-sm font-medium mb-2">Nổi bật</p>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-pink-600 transition leading-snug">
                        {{ $first->title }}
                    </h2>
                    @if($first->excerpt)
                        <p class="text-gray-500 text-sm leading-relaxed mb-4 line-clamp-3">
                            {{ $first->excerpt }}
                        </p>
                    @endif
                    <div class="flex items-center gap-3 text-xs text-gray-400">
                        <span><i class="far fa-calendar mr-1"></i>{{ $first->published_at?->format('d/m/Y') }}</span>
                        <span><i class="far fa-eye mr-1"></i>{{ number_format($first->view_count) }} lượt xem</span>
                    </div>
                </div>
            </div>
        </a>

        {{-- Các bài còn lại --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($blogs->skip(1) as $blog)
            <article class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="block overflow-hidden h-48">
                    @if($blog->thumbnail)
                        <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center">
                            <i class="fas fa-newspaper text-pink-300 text-3xl"></i>
                        </div>
                    @endif
                </a>
                <div class="p-5">
                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                        <span><i class="far fa-calendar mr-1"></i>{{ $blog->published_at?->format('d/m/Y') }}</span>
                        <span><i class="far fa-eye mr-1"></i>{{ number_format($blog->view_count) }}</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-pink-600 transition leading-snug">
                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h3>
                    @if($blog->excerpt)
                        <p class="text-gray-500 text-sm line-clamp-2 mb-3">{{ $blog->excerpt }}</p>
                    @endif
                    <a href="{{ route('blogs.show', $blog->slug) }}"
                       class="text-pink-600 text-sm font-medium hover:underline inline-flex items-center gap-1">
                        Đọc tiếp <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $blogs->links() }}
        </div>

    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-newspaper text-5xl mb-4 block"></i>
            <p class="font-medium">Chưa có bài viết nào</p>
        </div>
    @endif
</div>
@endsection
