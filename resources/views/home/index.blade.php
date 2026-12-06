@extends('layouts.app')
@section('title', 'Beautify Shop - Mỹ Phẩm Chính Hãng')

@push('styles')
<style>

.hero-swiper {
    width: 100%;
    overflow: hidden;
}

.hero-swiper .swiper-slide {
    width: 100%;
    height: 100%;
}

.hero-swiper .swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    display: block;
}
.hero-swiper {
    --swiper-navigation-size: 30px;   /* cỡ mũi tên */
    --swiper-navigation-color: #fff;  /* màu mũi tên */
}

.hero-swiper .swiper-button-prev,
.hero-swiper .swiper-button-next {
    width: 60px;
    height: 60px;
    background: rgba(213, 218, 230, 0.4);  /* xám mờ */
    border-radius: 50%;
    transition: background 0.2s;
}

.hero-swiper .swiper-button-prev:hover,
.hero-swiper .swiper-button-next:hover {
    background: rgba(107, 114, 128, 0.7);
}

.hero-swiper .swiper-slide a {
    display: block;
    width: 100%;
    height: 100%;
}
</style>
@endpush

@section('content')


{{-- ── HERO SLIDER ── --}}
<section>
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">

            {{-- Banner 1 --}}
            <div class="swiper-slide">
                <a href="{{ route('products.index') }}">
                    <img
                        src="{{ asset('images/banner-5.png') }}"
                        alt="Beautify Shop - Mỹ phẩm chính hãng"
                    >
                </a>
            </div>

            {{-- Banner 2 --}}
            <div class="swiper-slide">
                <a href="{{ route('products.index') }}">
                    <img
                        src="{{ asset('images/banner-7.png') }}"
                        alt="Ưu đãi mỹ phẩm đặc biệt"
                    >
                </a>
            </div>

            {{-- Banner 3 --}}
            <div class="swiper-slide">
                <a href="{{ route('products.index') }}">
                    <img
                        src="{{ asset('images/banner-4.png') }}"
                        alt="Ưu đãi mỹ phẩm đặc biệt"
                    >
                </a>
            </div>

        </div>

        {{-- Pagination --}}
        <div class="swiper-pagination"></div>

        {{-- Navigation --}}
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</section>



{{-- ── PROMO BANNERS ── --}}
@if($promoBanners->isNotEmpty())
<section class="py-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($promoBanners as $banner)
            <a href="{{ $banner->link ?? '#' }}"
               class="relative block overflow-hidden rounded-2xl group" style="height:180px">
                @if($banner->image)
                    <img src="{{ asset('storage/' . $banner->image) }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-pink-400 to-rose-300"></div>
                @endif
                <div class="absolute inset-0 bg-black/20 flex items-center px-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-1">{{ $banner->title }}</h3>
                        @if($banner->subtitle)
                            <p class="text-white/80 text-sm mb-3">{{ $banner->subtitle }}</p>
                        @endif
                        @if($banner->button_text)
                            <span class="bg-white text-pink-600 text-xs font-semibold px-4 py-1.5 rounded-full">
                                {{ $banner->button_text }}
                            </span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── FLASH SALE ── --}}
@if($flashSaleProducts->isNotEmpty())
<section class="py-8 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <i class="fas fa-bolt text-red-600 text-2xl animate-pulse"></i>
                    <h2 class="text-3xl font-bold text-gray-900">Flash Sale</h2>
                </div>
                @if($flashSaleEndsAt)
                <div class="flex items-center gap-1.5" id="countdown" data-ends="{{ $flashSaleEndsAt->timestamp }}">
                    <span class="text-gray-400 text-sm">Kết thúc sau</span>
                    <div class="countdown-box" id="cd-h">00</div>
                    <span class="text-red-600 font-bold text-lg">:</span>
                    <div class="countdown-box" id="cd-m">00</div>
                    <span class="text-red-600 font-bold text-lg">:</span>
                    <div class="countdown-box" id="cd-s">00</div>
                </div>
                @endif
            </div>
            <a href="{{ route('products.flash-sale') }}" class="text-pink-600 text-sm font-medium hover:underline flex items-center gap-1">
                Xem tất cả <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4">
            @foreach($flashSaleProducts as $product)
                @include('components.product-card', ['product' => $product, 'showFlashBadge' => true])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── DANH MỤC NỔI BẬT ── --}}
@if($featuredCategories->isNotEmpty())
<section class="py-10 bg-pink-50/50">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Danh Mục Nổi Bật</h2>
        <div class="flex flex-wrap justify-center gap-x-25 gap-y-5">
            @foreach($featuredCategories as $cat)
            <a href="{{ route('categories.show', $cat->slug) }}" class="group text-center">
                <div class="w-16 h-16 mx-auto mb-2 rounded-full bg-white shadow overflow-hidden group-hover:shadow-pink-200 group-hover:shadow-md transition-all group-hover:-translate-y-1 duration-200 flex items-center justify-center">
                    @if($cat->image)
                        <img src="{{ asset('storage/' . $cat->image) }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-spa text-pink-300 text-xl"></i>
                    @endif
                </div>
                <p class="text-xs font-medium text-gray-700 group-hover:text-pink-600 transition leading-tight">
                    {{ $cat->name }}
                </p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── SẢN PHẨM NỔI BẬT ── --}}
@if($featuredProducts->isNotEmpty())
<section class="py-10 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Sản Phẩm Nổi Bật</h2>
            <a href="{{ route('products.index') }}" class="text-pink-600 text-sm font-medium hover:underline flex items-center gap-1">
                Xem tất cả <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($featuredProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── SẢN PHẨM THEO DANH MỤC ── --}}
@if($categoriesWithProducts->isNotEmpty())
<section class="py-10 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Mua Sắm Theo Danh Mục</h2>

        {{-- Tabs --}}
        <div class="flex gap-2 mb-6 overflow-x-auto scrollbar-hide">
            @foreach($categoriesWithProducts as $i => $cat)
            <button onclick="switchTab({{ $i }})" id="tab-{{ $i }}"
                    class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap transition
                           {{ $i === 0 ? 'bg-pink-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:border-pink-400' }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        @foreach($categoriesWithProducts as $i => $cat)
        <div id="panel-{{ $i }}" class="{{ $i !== 0 ? 'hidden' : '' }}">
            @if($cat->topProducts->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($cat->topProducts as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="text-center mt-6">
                    <a href="{{ route('categories.show', $cat->slug) }}"
                       class="inline-flex items-center gap-2 border border-pink-600 text-pink-600 px-6 py-2.5 rounded-full text-sm font-medium hover:bg-pink-600 hover:text-white transition">
                        Xem thêm {{ $cat->name }} <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @else
                <p class="text-center text-gray-400 py-10">Danh mục này chưa có sản phẩm</p>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ── BLOG ── --}}
@if($latestBlogs->isNotEmpty())
<section class="py-10 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Blog Làm Đẹp</h2>
            <a href="{{ route('blogs.index') }}" class="text-pink-600 text-sm font-medium hover:underline flex items-center gap-1">
                Xem tất cả <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($latestBlogs as $blog)
            <article class="group overflow-hidden rounded-2xl border border-gray-100 hover:shadow-lg transition-all duration-300">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="block overflow-hidden h-44">
                    @if($blog->thumbnail)
                        <img src="{{ asset('storage/' . $blog->thumbnail) }}" alt="{{ $blog->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center">
                            <i class="fas fa-newspaper text-pink-300 text-4xl"></i>
                        </div>
                    @endif
                </a>
                <div class="p-5">
                    <p class="text-gray-400 text-xs mb-2">
                        <i class="far fa-calendar mr-1"></i>{{ $blog->published_at?->format('d/m/Y') }}
                    </p>
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-pink-600 transition">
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
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
// Hero Swiper
new Swiper('.hero-swiper', {
    loop: true,
    autoplay: { delay: 2000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
});

// Category Tabs
function switchTab(idx) {
    document.querySelectorAll('[id^="tab-"]').forEach((tab, i) => {
        const active = i === idx;
        tab.className = tab.className
            .replace('bg-pink-600 text-white', '')
            .replace('bg-white text-gray-600 border border-gray-200 hover:border-pink-400', '');
        tab.className += active
            ? ' bg-pink-600 text-white'
            : ' bg-white text-gray-600 border border-gray-200 hover:border-pink-400';
    });
    document.querySelectorAll('[id^="panel-"]').forEach((panel, i) => {
        panel.classList.toggle('hidden', i !== idx);
    });
}

// Countdown Flash Sale
const countdownEl = document.getElementById('countdown');
if (countdownEl) {
    const endTs = parseInt(countdownEl.dataset.ends) * 1000;
    function tick() {
        const diff = endTs - Date.now();
        if (diff <= 0) return;
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        document.getElementById('cd-h').textContent = String(h).padStart(2, '0');
        document.getElementById('cd-m').textContent = String(m).padStart(2, '0');
        document.getElementById('cd-s').textContent = String(s).padStart(2, '0');
    }
    tick();
    setInterval(tick, 1000);
}
</script>
@endpush
