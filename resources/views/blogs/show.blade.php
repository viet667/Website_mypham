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

        {{-- BÌNH LUẬN --}}
        <div class="mt-10 pt-6 border-t border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                Bình luận ({{ $blog->comments->count() }})
            </h2>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-4">
                    <i class="fas fa-check-circle mr-1"></i>{{ session('success') }}
                </div>
            @endif

            {{-- Danh sách bình luận --}}
            @forelse($blog->comments as $comment)
            <div class="flex gap-3 py-3 border-b border-gray-50 last:border-0">
                <div class="w-9 h-9 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                    {{ mb_substr($comment->user->name ?? 'K', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900">
                        {{ $comment->user->name ?? 'Khách' }}
                        <span class="text-xs text-gray-400 font-normal ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                    </p>
                    <p class="text-sm text-gray-600 mt-1 whitespace-pre-line">{{ $comment->content }}</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 py-4">Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            @endforelse

            {{-- Form bình luận --}}
            @auth
                <form action="{{ route('blogs.comment', $blog->slug) }}" method="POST" class="mt-5">
                    @csrf
                    <textarea name="content" rows="3" required minlength="2" maxlength="1000"
                              placeholder="Viết bình luận của bạn..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('content') border-red-400 @enderror">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                            class="mt-2 bg-pink-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-pink-700 transition">
                        <i class="fas fa-paper-plane mr-1 text-xs"></i> Gửi bình luận
                    </button>
                </form>
            @else
                <div class="mt-5 bg-gray-50 rounded-xl p-4 text-sm text-gray-500 text-center">
                    <a href="{{ route('login') }}" class="text-pink-600 font-medium hover:underline">Đăng nhập</a> để bình luận bài viết này.
                </div>
            @endauth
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
