@extends('layouts.app')
@section('title', 'Beautify Shop - Tất cả sản phẩm')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex gap-6">

        {{-- SIDEBAR BỘ LỌC --}}
        <aside class="w-56 flex-shrink-0 hidden md:block">

            <div class="bg-white rounded-2xl p-5 shadow-sm mb-4">
                <h3 class="font-semibold text-gray-800 mb-3">Danh mục</h3>
                <ul class="space-y-1.5">
                    <li>
                        <a href="{{ route('products.index') }}"
                           class="text-sm {{ !request('category') ? 'text-pink-600 font-medium' : 'text-gray-600 hover:text-pink-600' }} transition">
                            Tất cả
                        </a>
                    </li>
                    @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                           class="text-sm {{ request('category') === $cat->slug ? 'text-pink-600 font-medium' : 'text-gray-600 hover:text-pink-600' }} transition">
                            {{ $cat->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Lọc giá --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm mb-4">
                <h3 class="font-semibold text-gray-800 mb-3">Khoảng giá bán</h3>
                <form method="GET">
                    @foreach(request()->except(['min_price', 'max_price', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="price_range"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-pink-400 mb-3">
                        <option value="">Tất cả mức giá</option>
                        <option value="under_200" @selected(request('price_range') == 'under_200')>
                            Dưới 200.000đ
                        </option>
                        <option value="200_500" @selected(request('price_range') == '200_500')>
                            200.000đ - 500.000đ
                        </option>
                        <option value="500_1000" @selected(request('price_range') == '500_1000')>
                            500.000đ - 1.000.000đ
                        </option>
                        <option value="1000_2000" @selected(request('price_range') == '1000_2000')>
                            1.000.000đ - 2.000.000đ
                        </option>
                        <option value="above_2000" @selected(request('price_range') == 'above_2000')>
                            Trên 2.000.000đ
                        </option>
                    </select>
                    <button type="submit"
                            class="w-full bg-pink-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition">
                        Áp dụng
                    </button>
                </form>
            </div>



            {{-- Thương hiệu --}}
            @if($brands->isNotEmpty())
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <h3 class="font-semibold text-gray-800 mb-3">Thương hiệu</h3>

                {{-- Tìm kiếm thương hiệu --}}
                <div class="relative mb-3">
                    <input type="text"
                        id="brand-search"
                        placeholder="Tìm thương hiệu..."
                        class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:border-pink-400">

                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>

                {{-- Danh sách thương hiệu --}}
                <ul id="brand-list" class="space-y-2 max-h-[300px] overflow-y-auto pr-1">
                    @foreach($brands as $brand)
                    <li class="brand-item">
                        <a href="{{ route('products.index', array_merge(request()->all(), ['brand' => $brand, 'page' => null])) }}"
                        class="flex items-center justify-between text-sm
                        {{ request('brand') === $brand ? 'text-pink-600 font-semibold' : 'text-gray-600 hover:text-pink-600' }}
                        transition">

                            <span class="truncate">{{ $brand }}</span>

                            @if(request('brand') === $brand)
                                <i class="fas fa-check text-pink-600 text-xs ml-2"></i>
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>

                <p id="brand-empty" class="hidden text-xs text-gray-400 text-center py-3">
                    Không tìm thấy thương hiệu
                </p>
            </div>
            @endif

            {{-- Tìm kiếm thương hiệu --}}
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const search = document.getElementById('brand-search');
                const items = document.querySelectorAll('.brand-item');
                const empty = document.getElementById('brand-empty');

                if (!search) return;

                search.addEventListener('input', function () {
                    const keyword = this.value.trim().toLowerCase();
                    let visible = 0;

                    items.forEach(item => {
                        const name = item.textContent.trim().toLowerCase();
                        const matched = name.includes(keyword);

                        item.classList.toggle('hidden', !matched);

                        if (matched) visible++;
                    });

                    empty.classList.toggle('hidden', visible > 0);
                });
            });
            </script>

        </aside>

        {{-- PHẦN CHÍNH --}}
        <div class="flex-1 min-w-0">

            {{-- Toolbar --}}
            <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                <p class="text-gray-500 text-sm">
                    Tìm thấy <span class="font-semibold text-gray-900">{{ $products->total() }}</span> sản phẩm
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500">Sắp xếp:</span>
                    <select onchange="window.location=this.value"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400">
                        @foreach([
                            ''            => 'Mặc định',
                            'bestseller'  => 'Bán chạy nhất',
                            'newest'      => 'Mới nhất',
                            'price_asc'   => 'Giá tăng dần',
                            'price_desc'  => 'Giá giảm dần',
                        ] as $val => $label)
                        <option value="{{ request()->fullUrlWithQuery(['sort' => $val]) }}"
                                {{ request('sort', '') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Grid sản phẩm --}}
            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-20 text-gray-400">
                    <i class="fas fa-box-open text-5xl mb-4 block"></i>
                    <p class="text-lg font-medium">Không tìm thấy sản phẩm</p>
                    <p class="text-sm mt-1">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block text-pink-600 hover:underline text-sm">
                        Xem tất cả sản phẩm
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
