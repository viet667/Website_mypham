@extends('layouts.app')
@section('title', 'Tìm kiếm: ' . $q)

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-xl font-bold text-gray-900 mb-2">
        Kết quả tìm kiếm: <span class="text-pink-600">"{{ $q }}"</span>
    </h1>
    <p class="text-gray-500 text-sm mb-6">Tìm thấy {{ $products->total() }} sản phẩm</p>

    @if($products->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-search text-5xl mb-4 block"></i>
            <p class="font-medium">Không tìm thấy sản phẩm nào</p>
            <p class="text-sm mt-1">Thử tìm với từ khóa khác</p>
        </div>
    @endif
</div>
@endsection
