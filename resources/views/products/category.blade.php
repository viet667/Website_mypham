@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-pink-600 transition">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        @if($category->parent)
            <a href="{{ route('categories.show', $category->parent->slug) }}"
               class="hover:text-pink-600 transition">{{ $category->parent->name }}</a>
            <i class="fas fa-chevron-right text-xs"></i>
        @endif
        <span class="text-gray-900 font-medium">{{ $category->name }}</span>
    </div>

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-gray-500 text-sm mt-1">{{ $category->description }}</p>
        @endif
    </div>

    {{-- Toolbar --}}
    <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
        <p class="text-gray-500 text-sm">
            <span class="font-semibold text-gray-900">{{ $products->total() }}</span> sản phẩm
        </p>
        <select onchange="window.location=this.value"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400">
            @foreach([
                ''           => 'Mặc định',
                'bestseller' => 'Bán chạy nhất',
                'newest'     => 'Mới nhất',
                'price_asc'  => 'Giá tăng dần',
                'price_desc' => 'Giá giảm dần',
            ] as $val => $label)
            <option value="{{ request()->fullUrlWithQuery(['sort' => $val]) }}"
                    {{ request('sort', '') === $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Grid --}}
    @if($products->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-box-open text-5xl mb-4 block"></i>
            <p class="font-medium">Danh mục này chưa có sản phẩm</p>
            <a href="{{ route('home') }}" class="mt-3 inline-block text-pink-600 hover:underline text-sm">
                Về trang chủ
            </a>
        </div>
    @endif
</div>
@endsection
