@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-pink-600">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="{{ route('categories.show', $product->category->slug) }}"
           class="hover:text-pink-600">{{ $product->category->name }}</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-900 font-medium line-clamp-1">{{ $product->name }}</span>
    </div>

    {{-- Chi tiết sản phẩm --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            {{-- ẢNH SẢN PHẨM --}}
            <div>
                {{-- Ảnh chính --}}
                <div class="rounded-2xl overflow-hidden bg-gray-50 mb-3" style="padding-top: 100%; position: relative">
                    @if($product->images->isNotEmpty())
                        <img id="main-image"
                             src="{{ asset('storage/' . $product->images->first()->image_url) }}"
                             alt="{{ $product->name }}"
                             class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-image text-gray-200 text-6xl"></i>
                        </div>
                    @endif
                </div>

                {{-- Ảnh phụ --}}
                @if($product->images->count() > 1)
                <div class="flex gap-2 overflow-x-auto scrollbar-hide">
                    @foreach($product->images as $img)
                    <button onclick="document.getElementById('main-image').src='{{ asset('storage/' . $img->image_url) }}'"
                            class="w-16 h-16 flex-shrink-0 rounded-xl overflow-hidden border-2 border-transparent hover:border-pink-400 transition">
                        <img src="{{ asset('storage/' . $img->image_url) }}"
                             class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- THÔNG TIN SẢN PHẨM --}}
            <div>
                {{-- Brand & tags --}}
                <div class="flex items-center gap-2 flex-wrap mb-2">
                    @if($product->brand)
                        <span class="text-pink-600 font-medium text-sm">{{ $product->brand }}</span>
                    @endif
                    @foreach($product->tags as $tag)
                        <span class="bg-pink-50 text-pink-600 text-xs px-2 py-0.5 rounded-full">{{ $tag->name }}</span>
                    @endforeach
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-3 leading-snug">{{ $product->name }}</h1>

                {{-- Rating --}}
                @if($product->reviews->isNotEmpty())
                <div class="flex items-center gap-2 mb-4">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= $product->average_rating ? 'fas' : 'far' }} fa-star text-yellow-400 text-sm"></i>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500">{{ $product->average_rating }}/5 ({{ $product->reviews->count() }} đánh giá)</span>
                </div>
                @endif

                {{-- Giá --}}
                <div class="flex items-end gap-3 mb-4">
                    <span class="text-3xl font-bold text-pink-600">
                        {{ number_format($product->current_price) }}đ
                    </span>
                    @if($product->sale_price)
                        <span class="text-gray-400 text-lg line-through">{{ number_format($product->price) }}đ</span>
                        <span class="bg-pink-600 text-white text-sm font-bold px-2 py-0.5 rounded-full">
                            -{{ $product->discount_percent }}%
                        </span>
                    @endif
                </div>

                {{-- Mô tả ngắn --}}
                @if($product->short_description)
                    <p class="text-gray-600 text-sm mb-5 leading-relaxed">{{ $product->short_description }}</p>
                @endif

                {{-- Tồn kho --}}
                <div class="flex items-center gap-2 mb-5 text-sm">
                    @if($product->stock > 0)
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        <span class="text-green-600 font-medium">Còn hàng</span>
                        <span class="text-gray-400">({{ $product->stock }} sản phẩm)</span>
                    @else
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                        <span class="text-red-600 font-medium">Hết hàng</span>
                    @endif
                </div>

                {{-- Chọn số lượng & thêm giỏ --}}
                @if($product->stock > 0)
                <div class="flex items-center gap-3 mb-5">
                    {{-- Số lượng --}}
                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                        <button onclick="changeQty(-1)"
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition text-lg">−</button>
                        <input type="number" id="qty" value="1" min="1" max="{{ $product->stock }}"
                               class="w-12 h-10 text-center text-sm font-medium outline-none border-x border-gray-200">
                        <button onclick="changeQty(1)"
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition text-lg">+</button>
                    </div>

                    {{-- Thêm vào giỏ --}}
                    <button onclick="addToCart({{ $product->id }}, parseInt(document.getElementById('qty').value))"
                            class="flex-1 bg-pink-600 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-pink-700 active:scale-95 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                </div>
                @endif

                {{-- Thông tin thêm --}}
                <div class="border-t border-gray-100 pt-4 space-y-2 text-sm text-gray-600">
                    @if($product->origin)
                        <p><span class="font-medium text-gray-800 w-28 inline-block">Xuất xứ:</span> {{ $product->origin }}</p>
                    @endif
                    @if($product->sku)
                        <p><span class="font-medium text-gray-800 w-28 inline-block">Mã SP:</span> {{ $product->sku }}</p>
                    @endif
                    <p><span class="font-medium text-gray-800 w-28 inline-block">Đã bán:</span> {{ number_format($product->sold_count) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- MÔ TẢ CHI TIẾT --}}
    @if($product->description || $product->how_to_use || $product->ingredients)
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">

        {{-- Tabs --}}
        <div class="flex gap-1 border-b border-gray-100 mb-5">
            @if($product->description)
            <button onclick="switchDetailTab('desc')" id="tab-desc"
                    class="px-5 py-2.5 text-sm font-medium border-b-2 border-pink-600 text-pink-600 transition">
                Mô tả
            </button>
            @endif
            @if($product->how_to_use)
            <button onclick="switchDetailTab('how')" id="tab-how"
                    class="px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                Cách dùng
            </button>
            @endif
            @if($product->ingredients)
            <button onclick="switchDetailTab('ing')" id="tab-ing"
                    class="px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
                Thành phần
            </button>
            @endif
        </div>

        @if($product->description)
        <div id="panel-desc" class="prose prose-sm max-w-none text-gray-600 leading-relaxed">
            {!! $product->description !!}
        </div>
        @endif
        @if($product->how_to_use)
        <div id="panel-how" class="hidden prose prose-sm max-w-none text-gray-600 leading-relaxed">
            {!! $product->how_to_use !!}
        </div>
        @endif
        @if($product->ingredients)
        <div id="panel-ing" class="hidden prose prose-sm max-w-none text-gray-600 leading-relaxed">
            {!! $product->ingredients !!}
        </div>
        @endif
    </div>
    @endif

    {{-- ĐÁNH GIÁ --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-900 mb-5">
            Đánh giá <span class="text-gray-400 font-normal text-sm">({{ $product->reviews->count() }})</span>
        </h2>

        @forelse($product->reviews as $review)
        <div class="border-b border-gray-50 pb-4 mb-4 last:border-0 last:mb-0">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center text-sm font-bold text-pink-600">
                    {{ mb_substr($review->user->name ?? 'K', 0, 1) }}
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $review->user->name ?? 'Khách' }}</p>
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-yellow-400 text-xs"></i>
                        @endfor
                    </div>
                </div>
                <span class="ml-auto text-xs text-gray-400">{{ $review->created_at->format('d/m/Y') }}</span>
            </div>
            @if($review->comment)
                <p class="text-sm text-gray-600 mt-1 ml-10">{{ $review->comment }}</p>
            @endif
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-6">Chưa có đánh giá nào</p>
        @endforelse
    </div>

    {{-- SẢN PHẨM LIÊN QUAN --}}
    @if($relatedProducts->isNotEmpty())
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-5">Sản phẩm liên quan</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($relatedProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
// Thay đổi số lượng
function changeQty(delta) {
    const input = document.getElementById('qty');
    const max   = parseInt(input.max);
    const newVal = parseInt(input.value) + delta;
    if (newVal >= 1 && newVal <= max) input.value = newVal;
}

// Tab mô tả chi tiết
function switchDetailTab(id) {
    ['desc', 'how', 'ing'].forEach(name => {
        const tab   = document.getElementById('tab-' + name);
        const panel = document.getElementById('panel-' + name);
        if (!tab) return;
        const active = name === id;
        tab.className = tab.className
            .replace('border-pink-600 text-pink-600', '')
            .replace('border-transparent text-gray-500 hover:text-gray-700', '');
        tab.className += active
            ? ' border-pink-600 text-pink-600'
            : ' border-transparent text-gray-500 hover:text-gray-700';
        panel?.classList.toggle('hidden', !active);
    });
}
</script>
@endpush
