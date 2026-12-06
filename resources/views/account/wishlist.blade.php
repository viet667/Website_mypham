@extends('layouts.app')
@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        @include('account._sidebar')

        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-5">
                    Sản phẩm yêu thích
                    <span class="text-gray-400 font-normal text-sm ml-1">({{ $wishlists->total() }})</span>
                </h2>

                @if($wishlists->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($wishlists as $wishlist)
                            @if($wishlist->product)
                                @include('components.product-card', [
                                    'product' => $wishlist->product
                                ])
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-6">
                        {{ $wishlists->links() }}
                    </div>
                @else
                    <div class="text-center py-16 text-gray-400">
                        <i class="far fa-heart text-5xl mb-4 block"></i>
                        <p class="font-medium text-gray-600">Chưa có sản phẩm yêu thích</p>
                        <p class="text-sm mt-1">Nhấn vào icon ❤️ trên sản phẩm để lưu lại</p>
                        <a href="{{ route('products.index') }}"
                           class="mt-5 inline-block bg-pink-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-pink-700 transition">
                            Khám phá sản phẩm
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
