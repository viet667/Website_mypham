@extends('layouts.app')
@section('title', $blog->title)

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="max-w-3xl mx-auto">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-pink-600 transition">Trang chủ</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('blogs.index') }}" class="hover:text-pink-600 transition">Blog</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-600 line-clamp-1">{{ $blog->title }}</span>
        </div>

        {{-- Tiêu đề --}}
        <h1 class="text-3xl font-bold text-gray-900 leading-snug mb-4">{{ $blog->title }}</h1>

        {{-- Meta --}}
        <div class="flex items-center gap-4 text-sm text-gray-400 mb-6 pb-6 border-b border-gray-100">
            <span><i class="far fa-calendar mr-1"></i>{{ $blog->published_at?->format('d/m/Y') }}</span>
            <span><i class="far fa-eye mr-1"></i>{{ number_format($blog->view_count) }} lượt xem</span>
        </div>

        {{-- Thumbnail --}}
        @if($blog->thumbnail)
        <div class="rounded-2xl overflow-hidden mb-8" style="height: 360px">
            <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                 alt="{{ $blog->title }}"
                 class="w-full h-full object-cover">
        </div>
        @endif

        {{-- Excerpt --}}
        @if($blog->excerpt)
        <p class="text-lg text-gray-600 leading-relaxed mb-6 font-medium border-l-4 border-pink-500 pl-4">
            {{ $blog->excerpt }}
        </p>
        @endif

        {{-- Nội dung --}}
        <div class="prose prose-sm md:prose max-w-none text-gray-700 leading-relaxed">
            {!! $blog->content !!}
        </div>

        {{-- Share --}}
        <div class="mt-10 pt-6 border-t border-gray-100 flex items-center gap-3">
            <span class="text-sm font-medium text-gray-600">Chia sẻ:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
               target="_blank"
               class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white hover:opacity-80 transition">
                <i class="fab fa-facebook-f text-sm"></i>
            </a>
            <button onclick="navigator.clipboard.writeText('{{ request()->url() }}'); showToast('Đã sao chép link!', 'success')"
                    class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition">
                <i class="fas fa-link text-sm"></i>
            </button>
        </div>
    </div>

    {{-- Bài viết liên quan --}}
    @if($relatedBlogs->isNotEmpty())
    <div class="max-w-3xl mx-auto mt-12">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Bài viết liên quan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($relatedBlogs as $related)
            <article class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
                <a href="{{ route('blogs.show', $related->slug) }}" class="block overflow-hidden h-40">
                    @if($related->thumbnail)
                        <img src="{{ asset('storage/' . $related->thumbnail) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-pink-50 flex items-center justify-center">
                            <i class="fas fa-newspaper text-pink-200 text-3xl"></i>
                        </div>
                    @endif
                </a>
                <div class="p-4">
                    <p class="text-xs text-gray-400 mb-1">{{ $related->published_at?->format('d/m/Y') }}</p>
                    <h3 class="font-medium text-gray-900 text-sm line-clamp-2 group-hover:text-pink-600 transition">
                        <a href="{{ route('blogs.show', $related->slug) }}">{{ $related->title }}</a>
                    </h3>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
