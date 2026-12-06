@extends('layouts.app')
@section('title', 'Flash Sale')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-6">
        <i class="fas fa-bolt text-red-600 text-3xl animate-pulse"></i>
        <h1 class="text-2xl font-bold text-gray-900">Flash Sale</h1>
    </div>

    @if($products->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product, 'showFlashBadge' => true])
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-bolt text-5xl mb-4 block"></i>
            <p class="font-medium">Hiện không có Flash Sale</p>
        </div>
    @endif
</div>
@endsection
