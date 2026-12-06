
@php
    $price       = $product->sale_price ?? $product->price;
    $discountPct = $product->discount_percent;
    $image       = $product->primaryImage?->image_url;
@endphp

<div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-200 group">

    {{-- Ảnh --}}
    <a href="{{ route('products.show', $product->slug) }}"
       class="block relative overflow-hidden aspect-square">

        @if($image)
            <img src="{{ asset('storage/' . $image) }}"
                 alt="{{ $product->name }}"
                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="absolute inset-0 bg-pink-50 flex items-center justify-center">
                <i class="fas fa-image text-pink-200 text-4xl"></i>
            </div>
        @endif

        {{-- Badges --}}
        <div class="absolute top-2 left-2 flex flex-col gap-1">
            @if($discountPct > 0)
                <span class="bg-pink-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                    -{{ $discountPct }}%
                </span>
            @endif

            @if(isset($showFlashBadge) && $product->is_flash_sale)
                <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                    <i class="fas fa-bolt text-yellow-300 text-xs"></i> SALE
                </span>
            @endif
        </div>

        {{-- Hết hàng --}}
        @if($product->stock <= 0)
            <div class="absolute inset-0 bg-white/60 flex items-center justify-center">
                <span class="bg-gray-800 text-white text-xs font-medium px-3 py-1.5 rounded-full">
                    Hết hàng
                </span>
            </div>
        @endif

        {{-- Nút yêu thích --}}
        @auth
            <button onclick="event.preventDefault(); event.stopPropagation(); toggleWishlist({{ $product->id }}, this)"
                    class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full shadow flex items-center justify-center text-gray-400 hover:text-pink-600 transition opacity-0 group-hover:opacity-100">
                <i class="far fa-heart text-sm"></i>
            </button>
        @endauth
    </a>

    {{-- Thông tin --}}
    <div class="p-3 flex flex-col">

        {{-- Thương hiệu: cố định 1 dòng --}}
        <div class="h-[18px] mb-1 overflow-hidden">
            @if($product->brand)
                <p class="text-pink-500 text-xs font-medium truncate">
                    {{ $product->brand }}
                </p>
            @endif
        </div>

        {{-- Tên sản phẩm: luôn cố định 2 dòng --}}
        <a href="{{ route('products.show', $product->slug) }}"
        class="block font-medium text-gray-900 text-sm leading-5 hover:text-pink-600 transition mb-2 h-10 overflow-hidden"
        style="display: -webkit-box;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 2;
                text-overflow: ellipsis;">
            {{ $product->name }}
        </a>

        {{-- Giá: cố định chiều cao --}}
        <div class="flex items-center gap-2 mb-2.5 min-h-[24px]">
            <span class="text-pink-600 font-bold text-lg whitespace-nowrap">
                {{ number_format($price) }}đ
            </span>

            @if($product->sale_price)
                <span class="text-gray-400 text-lg line-through whitespace-nowrap">
                    {{ number_format($product->price) }}đ
                </span>
            @endif
        </div>

        {{-- Số lượng còn lại --}}
        <div class="flex items-center gap-1 text-xs mb-2.5 min-h-[18px]">
            @if($product->stock > 0)
                <i class="fas fa-box-open text-pink-500"></i>
                <span class="text-gray-500">
                    Còn <strong class="text-pink-600">{{ number_format($product->stock) }}</strong> sản phẩm
                </span>
            @else
                <i class="fas fa-times-circle text-red-500"></i>
                <span class="text-red-500 font-medium">Đã hết hàng</span>
            @endif
        </div>

        {{-- Nút thêm vào giỏ --}}
        @if($product->stock > 0)
            <button onclick="addToCart({{ $product->id }})"
                    class="w-full bg-pink-600 text-white text-xs font-semibold py-2 rounded-xl hover:bg-pink-700 active:scale-95 transition-all flex items-center justify-center gap-1.5">
                <i class="fas fa-cart-plus"></i> Thêm vào giỏ
            </button>
        @else
            <button disabled
                    class="w-full bg-gray-100 text-gray-400 text-xs py-2 rounded-xl cursor-not-allowed">
                Hết hàng
            </button>
        @endif

    </div>
</div>
