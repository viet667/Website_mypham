<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beautify Shop')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-800">

{{-- HEADER --}}
@php
    $navCategories = \App\Models\Category::query()
        ->root()
        ->active()
        ->with(['children' => function ($query) {
            $query->active()->orderBy('sort_order');
        }])
        ->orderBy('sort_order')
        ->get();
@endphp
@php
    $navBase = 'px-5 py-2.5 text-base font-medium whitespace-nowrap rounded-full transition';
    $navOn   = 'bg-pink-600 text-white';
    $navOff  = 'text-gray-600 hover:text-pink-600 hover:bg-pink-50';

    $isFlash    = request()->routeIs('products.flash-sale');
    $isHome     = request()->routeIs('home');
    $isProducts = request()->routeIs('products.*', 'categories.*') && !$isFlash;
    $isBlog     = request()->routeIs('blogs.*');
    $isVoucher  = request()->routeIs('vouchers.*');
@endphp

<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="w-full px-4 lg:px-6">
        <div class="flex items-center gap-2 py-5">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="shrink-0">
                <span class="text-5xl xl:text-7xl font-bold text-pink-600">Beautify<span class="text-gray-800">Shop</span></span>
            </a>

            {{-- NAVIGATION (desktop) --}}
            <nav class="hidden lg:flex flex-1 items-center justify-center gap-2">
                <a href="{{ route('home') }}" class="{{ $navBase }} {{ $isHome ? $navOn : $navOff }}">
                    Trang chủ
                </a>

                <div class="relative group">
                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-1.5 {{ $navBase }} {{ $isProducts ? $navOn : $navOff }}">
                        Sản phẩm
                        <i class="fas fa-chevron-down text-xs opacity-60 group-hover:rotate-180 transition-transform duration-200"></i>
                    </a>

                    <div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-gray-100 min-w-[220px] py-2">
                            @foreach($navCategories as $cat)
                                <div class="relative group/sub">
                                    <a href="{{ route('categories.show', $cat->slug) }}"
                                       class="flex items-center justify-between gap-4 px-4 py-2.5 text-sm text-gray-600 hover:text-pink-600 hover:bg-pink-50 transition">
                                        {{ $cat->name }}
                                        @if($cat->children->isNotEmpty())
                                            <i class="fas fa-chevron-right text-[10px] opacity-50"></i>
                                        @endif
                                    </a>

                                    @if($cat->children->isNotEmpty())
                                        <div class="absolute left-full top-0 pl-1 opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200">
                                            <div class="bg-white rounded-xl shadow-xl border border-gray-100 min-w-[200px] py-2">
                                                @foreach($cat->children as $child)
                                                    <a href="{{ route('categories.show', $child->slug) }}"
                                                       class="block px-4 py-2.5 text-sm text-gray-600 hover:text-pink-600 hover:bg-pink-50 transition">
                                                        {{ $child->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('products.flash-sale') }}"
                   class="flex items-center gap-1.5 {{ $navBase }} font-bold
                          {{ $isFlash ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600 hover:bg-red-100' }}">
                    <i class="fas fa-bolt {{ $isFlash ? 'text-yellow-300' : 'text-yellow-500' }}"></i> Flash Sale
                </a>

                <a href="{{ route('vouchers.index') }}" class="flex items-center gap-1.5 {{ $navBase }} {{ $isVoucher ? $navOn : $navOff }}">
                    <i class="fas fa-ticket-alt"></i> Voucher
                </a>

                <a href="{{ route('blogs.index') }}" class="{{ $navBase }} {{ $isBlog ? $navOn : $navOff }}">
                    Blog
                </a>
            </nav>

            {{-- Search --}}
            <form action="{{ route('products.search') }}" method="GET" class="flex-1 lg:flex-none lg:w-56 xl:w-90 ml-auto lg:ml-0">
                <div class="flex bg-gray-100 rounded-full overflow-hidden border border-transparent focus-within:border-pink-400 focus-within:bg-white transition-all">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Tìm kiếm sản phẩm mong muốn..."
                           class="flex-1 min-w-0 px-4 py-2.5 bg-transparent outline-none text-sm">
                    <button type="submit" class="px-4 text-pink-600 hover:text-pink-700">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            {{-- Giỏ hàng + tài khoản --}}
            <div class="flex items-center gap-3 shrink-0">

                @guest
                    <div class="flex items-center gap-2 text-base font-medium text-gray-600">
                        <a href="{{ route('login') }}" class="hover:text-pink-600 transition whitespace-nowrap">Đăng nhập</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('register') }}" class="hover:text-pink-600 transition whitespace-nowrap">Đăng ký</a>
                    </div>
                @else
                    <a href="{{ route('wishlist.index') }}" class="p-2 text-gray-600 hover:text-pink-600 transition">
                        <i class="far fa-heart text-2xl"></i>
                    </a>

                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-pink-600 transition">
                        <i class="fas fa-shopping-bag text-3xl"></i>
                        <span id="cart-count"
                            class="absolute -top-0.5 -right-0.5 bg-pink-600 text-white text-xs font-semibold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>

                    <div class="relative group">
                        <a href="{{ route('account.index') }}" class="flex items-center gap-1.5 text-base font-medium text-gray-600 hover:text-pink-600 transition py-2">
                            <span class="hidden md:inline max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] opacity-50"></i>
                            <i class="fas fa-user-circle text-3xl"></i>
                        </a>

                        <div class="absolute right-0 top-full pt-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[60]">
                            <div class="bg-white text-gray-700 rounded-xl shadow-xl border border-gray-100 min-w-[200px] py-2 text-sm">
                                <a href="{{ route('account.index') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                    <i class="fas fa-user-circle w-4"></i> Tài khoản của tôi
                                </a>
                                <a href="{{ route('account.orders') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                    <i class="fas fa-box w-4"></i> Đơn hàng của tôi
                                </a>
                                <a href="{{ route('vouchers.index', ['tab' => 'da-nhan']) }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                    <i class="fas fa-ticket-alt w-4"></i> Voucher của tôi
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                    <i class="far fa-heart w-4"></i> Yêu thích
                                </a>
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                    <i class="fas fa-cog w-4"></i> Quản trị
                                </a>
                                @endif
                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 hover:bg-pink-50 hover:text-pink-600 transition">
                                        <i class="fas fa-sign-out-alt w-4"></i> Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endguest
            </div>
        </div>

        {{-- NAVIGATION (mobile/tablet) --}}
        <nav class="flex lg:hidden items-center gap-1 overflow-x-auto scrollbar-hide pb-2">
            <a href="{{ route('home') }}" class="px-3 py-1.5 text-sm whitespace-nowrap rounded-full {{ $isHome ? $navOn : 'text-gray-600 hover:bg-pink-50' }}">Trang chủ</a>
            <a href="{{ route('products.index') }}" class="px-3 py-1.5 text-sm whitespace-nowrap rounded-full {{ $isProducts ? $navOn : 'text-gray-600 hover:bg-pink-50' }}">Sản phẩm</a>
            <a href="{{ route('products.flash-sale') }}" class="px-3 py-1.5 text-sm font-bold whitespace-nowrap rounded-full {{ $isFlash ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600' }}">
                <i class="fas fa-bolt {{ $isFlash ? 'text-yellow-300' : 'text-yellow-500' }}"></i> Flash Sale
            </a>
            <a href="{{ route('vouchers.index') }}" class="px-3 py-1.5 text-sm whitespace-nowrap rounded-full {{ $isVoucher ? $navOn : 'text-gray-600 hover:bg-pink-50' }}">Voucher</a>
            <a href="{{ route('blogs.index') }}" class="px-3 py-1.5 text-sm whitespace-nowrap rounded-full {{ $isBlog ? $navOn : 'text-gray-600 hover:bg-pink-50' }}">Blog</a>
        </nav>
    </div>
</header>

{{-- TOAST NOTIFICATION --}}
<div id="toast" class="fixed top-20 right-4 z-[100] hidden">
    <div class="bg-white border border-gray-100 shadow-xl rounded-xl px-5 py-3.5 flex items-center gap-3 text-sm font-medium min-w-[260px]">
        <i id="toast-icon" class="text-lg"></i>
        <span id="toast-message"></span>
    </div>
</div>

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => showToast('{{ session('success') }}', 'success'));
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => showToast('{{ session('error') }}', 'error'));
    </script>
@endif

{{-- CONTENT --}}
<main>
    @yield('content')
</main>

{{-- ── USP STRIP ── --}}
<div class="bg-gray-100 border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-100">
            @foreach([
                ['fas fa-shield-alt',    'text-pink-500',   '100% Chính Hãng',    'Cam kết hoàn tiền nếu hàng giả'],
                ['fas fa-shipping-fast', 'text-blue-500',   'Giao Hàng Nhanh',    'Miễn phí ship đơn trên 500k'],
                ['fas fa-undo',          'text-green-500',  'Đổi Trả 30 Ngày',   'Hoàn tiền 100% không cần lý do'],
                ['fas fa-headset',       'text-purple-500', 'Hỗ Trợ 24/7',       'Tư vấn tận tâm mọi lúc'],
            ] as [$icon, $color, $title, $desc])
            <div class="flex items-center gap-3 px-4 py-4">
                <i class="{{ $icon }} {{ $color }} text-2xl shrink-0"></i>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">{{ $title }}</p>
                    <p class="text-gray-400 text-xs">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- NEWSLETTER --}}
<section id="newsletter" class="bg-linear-to-r from-pink-500 to-rose-400 py-14 pb-5 scroll-mt-28">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-2">Đăng Ký Nhận Tin</h2>
        <p class="text-pink-100 text-sm mb-6">Nhận ngay mã giảm 10% và cập nhật deal hot mỗi ngày!</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST"
              class="flex max-w-md mx-auto gap-2">
            @csrf
            <input type="email" name="email" placeholder="Nhập email của bạn..."
                   class="flex-1 px-5 py-3 rounded-full text-sm text-gray-800 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-white">
            <button type="submit"
                    class="bg-white text-pink-600 font-semibold px-6 py-3 rounded-full text-sm hover:bg-pink-50 transition whitespace-nowrap">
                Đăng ký
            </button>
        </form>
        @error('email', 'newsletter')
            <p class="text-white text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
        @enderror

        {{-- Mã quà tặng sau khi đăng ký --}}
        @if($gift = session('newsletter_coupon'))
            <div class="max-w-md mx-auto mt-5 bg-white rounded-2xl p-4 flex items-center gap-4 text-left shadow-lg">
                <div class="w-14 h-14 rounded-xl bg-pink-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-gift text-pink-600 text-2xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-gray-500">Quà đăng ký nhận tin</p>
                    <p class="font-bold text-gray-900">{{ $gift['label'] }}</p>
                    <p class="text-xs text-gray-500">
                        Mã <span class="font-mono font-semibold text-pink-600">{{ $gift['code'] }}</span>
                        @if($gift['min'] > 0) · Đơn từ {{ number_format($gift['min']) }}đ @endif
                    </p>
                </div>
                @if($gift['granted'])
                    <a href="{{ route('cart.index') }}" class="text-sm bg-pink-600 text-white px-3 py-2 rounded-lg hover:bg-pink-700 shrink-0">Dùng ngay</a>
                @else
                    <a href="{{ route('register') }}" class="text-sm bg-pink-600 text-white px-3 py-2 rounded-lg hover:bg-pink-700 shrink-0">Nhận mã</a>
                @endif
            </div>
        @endif

        {{-- Hotline + freeship --}}
        <div class="flex flex-col md:flex-row items-center justify-center gap-2 md:gap-8 text-lg text-white mt-10 pt-4 border-t border-white/30 max-w-2xl mx-auto">
            <span><i class="fas fa-phone mr-1"></i> 1800 1234 (Miễn phí)</span>
            <span><i class="fas fa-shipping-fast mr-1"></i> Miễn phí ship đơn từ 500k</span>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="bg-gray-900 text-gray-400">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <div>
                <div class="text-xl font-bold text-white mb-3">
                    Beautify<span class="text-pink-400">Shop</span>
                </div>
                <p class="text-sm leading-relaxed mb-4">Mỹ phẩm chính hãng, cam kết 100% hàng thật, giá tốt nhất.</p>
                <div class="space-y-1.5 text-sm">
                    <p><i class="fas fa-phone mr-2 text-pink-400"></i>1234 5678</p>
                    <p><i class="fas fa-envelope mr-2 text-pink-400"></i>beautify@beautifyshop.vn</p>
                    <p><i class="fas fa-clock mr-2 text-pink-400"></i>8:00 - 22:00 (T2-CN)</p>
                </div>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Chính sách</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('pages.show', 'van-chuyen') }}" class="hover:text-pink-400 transition">Chính sách vận chuyển</a></li>
                    <li><a href="{{ route('pages.show', 'doi-tra') }}" class="hover:text-pink-400 transition">Chính sách đổi trả</a></li>
                    <li><a href="{{ route('pages.show', 'bao-mat') }}" class="hover:text-pink-400 transition">Chính sách bảo mật</a></li>
                    <li><a href="{{ route('pages.show', 'dieu-khoan') }}" class="hover:text-pink-400 transition">Điều khoản sử dụng</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Hỗ trợ</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('pages.show', 'huong-dan-mua-hang') }}" class="hover:text-pink-400 transition">Hướng dẫn mua hàng</a></li>
                    <li><a href="{{ route('account.orders') }}" class="hover:text-pink-400 transition">Kiểm tra đơn hàng</a></li>
                    <li><a href="{{ route('pages.show', 'cau-hoi-thuong-gap') }}" class="hover:text-pink-400 transition">Câu hỏi thường gặp</a></li>
                    <li><a href="{{ route('blogs.index') }}" class="hover:text-pink-400 transition">Blog làm đẹp</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Kết nối</h3>
                <div class="flex gap-3 mb-5">
                    <a href="#" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:opacity-80 transition">
                        <i class="fab fa-facebook-f text-white text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 rounded-full flex items-center justify-center hover:opacity-80 transition">
                        <i class="fab fa-instagram text-white text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-black rounded-full flex items-center justify-center hover:opacity-80 transition">
                        <i class="fab fa-tiktok text-white text-sm"></i>
                    </a>
                </div>
                <h4 class="text-white text-sm font-medium mb-2">Thanh toán</h4>
                <div class="flex flex-wrap gap-2">
                    <span class="bg-white text-gray-800 text-xs px-2.5 py-1 rounded font-medium">COD</span>
                    <span class="bg-white text-gray-800 text-xs px-2.5 py-1 rounded font-medium">MoMo</span>
                    <span class="bg-white text-gray-800 text-xs px-2.5 py-1 rounded font-medium">VNPay</span>
                    <span class="bg-white text-gray-800 text-xs px-2.5 py-1 rounded font-medium">ATM</span>
                </div>
            </div>
        </div>
    </div>
    <div class="border-t border-gray-800 py-5">
        <p class="text-center text-xs text-gray-500">© {{ date('Y') }} Đoàn Quốc Việt - 1921050687 - CNPM</p>
    </div>
</footer>

{{-- Scroll to top --}}
<button id="scroll-top"
        class="fixed bottom-6 right-6 w-11 h-11 bg-pink-600 text-white rounded-full shadow-lg hidden items-center justify-center hover:bg-pink-700 transition z-40"
        onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-arrow-up text-sm"></i>
</button>

{{-- Scripts --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
// Toast notification
function showToast(message, type = 'success') {
    const toast   = document.getElementById('toast');
    const icon    = document.getElementById('toast-icon');
    const msg     = document.getElementById('toast-message');
    icon.className = type === 'success'
        ? 'fas fa-check-circle text-green-500 text-lg'
        : 'fas fa-exclamation-circle text-red-500 text-lg';
    msg.textContent = message;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3500);
}

// Scroll to top
window.addEventListener('scroll', () => {
    const btn = document.getElementById('scroll-top');
    btn.classList.toggle('hidden', window.scrollY < 400);
    btn.classList.toggle('flex', window.scrollY >= 400);
});

// Thêm vào giỏ hàng (dùng ở mọi trang)
async function addToCart(productId, qty = 1) {
    const res  = await fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ product_id: productId, quantity: qty }),
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('cart-count').textContent = data.count;
        showToast(data.message, 'success');
    } else {
        showToast(data.message, 'error');
    }
}
async function toggleWishlist(productId, btn) {
    const res  = await fetch(`/yeu-thich/${productId}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF },
    });
    const data = await res.json();
    if (data.success) {
        const icon = btn.querySelector('i');
        if (data.added) {
            icon.className = 'fas fa-heart text-sm text-pink-600';
        } else {
            icon.className = 'far fa-heart text-sm';
        }
        showToast(data.message, 'success');
    }
}
</script>

@stack('scripts')
{{-- CHATBOT --}}
<div id="chatbot-widget" class="fixed bottom-6 left-6 z-50">

    <button id="chatbot-toggle"
            onclick="toggleChatbot()"
            class="w-14 h-14 bg-pink-600 text-white rounded-full shadow-xl flex items-center justify-center hover:bg-pink-700 transition-all hover:scale-110">
        <i class="fas fa-comments text-xl" id="chatbot-icon"></i>
    </button>

    {{-- Cửa sổ chat --}}
    <div id="chatbot-box"
         class="hidden absolute bottom-16 left-0 w-120 bg-white rounded-2xl shadow-2xl border border-gray-100 flex flex-col overflow-hidden"
         style="height: 560px">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-pink-600 to-rose-500 px-4 py-3 flex items-center gap-3">
            <div class="w-9 h-9 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-robot text-white text-sm"></i>
            </div>
            <div>
                <p class="text-white font-semibold text-sm">Beauty Assistant</p>
                <p class="text-pink-100 text-xs">Tư vấn mỹ phẩm 24/7</p>
            </div>
            <button onclick="toggleChatbot()" class="ml-auto text-white/70 hover:text-white transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Messages --}}
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 space-y-3">
            <div class="flex gap-2">
                <div class="w-7 h-7 bg-pink-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                    <i class="fas fa-robot text-pink-600 text-xs"></i>
                </div>
                <div class="bg-gray-100 rounded-2xl rounded-tl-sm px-3 py-2 max-w-[85%]">
                    <p class="text-sm text-gray-800">Xin chào! 👋 Tôi là Beauty Assistant của Beautify Shop.</p>
                    <p class="text-sm text-gray-800 mt-1">Bạn đang tìm sản phẩm gì? Hãy cho tôi biết:</p>
                    <ul class="text-xs text-gray-600 mt-1.5 space-y-0.5">
                        <li>• Loại da của bạn</li>
                        <li>• Vấn đề muốn giải quyết</li>
                        <li>• Ngân sách dự kiến</li>
                    </ul>
                </div>
            </div>

            {{-- Quick reply gợi ý --}}
            <div class="flex flex-wrap gap-1.5 pl-9">
                @foreach(['Da dầu mụn', 'Dưỡng ẩm da khô', 'Chống nắng', 'Trắng sáng da'] as $suggestion)
                <button onclick="sendQuickReply('{{ $suggestion }}')"
                        class="text-xs bg-pink-50 text-pink-600 border border-pink-200 px-3 py-1 rounded-full hover:bg-pink-100 transition">
                    {{ $suggestion }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Input --}}
        <div class="border-t border-gray-100 p-3">
            <div class="flex gap-2">
                <input type="text" id="chatbot-input"
                       placeholder="Nhập tin nhắn..."
                       class="flex-1 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-pink-400"
                       onkeypress="if(event.key==='Enter') sendMessage()">
                <button onclick="sendMessage()"
                        class="w-9 h-9 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition flex-shrink-0">
                    <i class="fas fa-paper-plane text-xs"></i>
                </button>
            </div>
        </div>
    </div>
</div>
<script>

let chatHistory = [];
let chatOpen = false;
let sending = false;

const CHAT_STORAGE_KEY = 'beautify_chat_history';

const MAX_SAVED_MESSAGES = 20;

function loadChatHistory() {
    try {
        const saved = localStorage.getItem(CHAT_STORAGE_KEY);

        if (saved) {
            chatHistory = JSON.parse(saved);

            if (!Array.isArray(chatHistory)) {
                chatHistory = [];
            }
        }
    } catch (error) {
        chatHistory = [];
        localStorage.removeItem(CHAT_STORAGE_KEY);
    }

    const container = document.getElementById('chatbot-messages');

    if (chatHistory.length === 0) return;

    container.innerHTML = '';

    chatHistory.forEach(item => {
        if (item.role === 'user') {
            appendMessage('user', item.content, false);
        } else if (item.role === 'assistant') {
            appendMessage('bot', item.content, false);
        }
    });
}

// Lưu lịch sử vào localStorage
function saveChatHistory() {
    try {
        localStorage.setItem(
            CHAT_STORAGE_KEY,
            JSON.stringify(chatHistory.slice(-MAX_SAVED_MESSAGES))
        );
    } catch (error) {
        console.warn('Không thể lưu lịch sử chatbot:', error);
    }
}

function toggleChatbot() {
    chatOpen = !chatOpen;

    const box = document.getElementById('chatbot-box');
    const icon = document.getElementById('chatbot-icon');

    box.classList.toggle('hidden', !chatOpen);

    icon.className = chatOpen
        ? 'fas fa-times text-xl'
        : 'fas fa-comments text-xl';

    if (chatOpen) {
        const container = document.getElementById('chatbot-messages');

        setTimeout(() => {
            container.scrollTop = container.scrollHeight;
        }, 50);
    }
}

function sendQuickReply(text) {
    if (sending) return;

    document.getElementById('chatbot-input').value = text;
    sendMessage();
}

async function sendMessage() {
    if (sending) return;

    const input = document.getElementById('chatbot-input');
    const message = input.value.trim();

    if (!message) return;

    sending = true;
    input.value = '';

    appendMessage('user', message);

    chatHistory.push({
        role: 'user',
        content: message
    });

    saveChatHistory();

    const loadingId = appendLoading();

    try {
        const res = await fetch('{{ route("chatbot.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            body: JSON.stringify({
                message: message,
                history: chatHistory.slice(-10),
            }),
        });

        if (res.status === 429) {
            removeLoading(loadingId);

            const errorMessage ='Bạn hỏi hơi nhanh rồi, vui lòng chờ một chút rồi thử lại nhé.';
            appendMessage('bot', errorMessage);

            chatHistory.push({
                role: 'assistant',
                content: errorMessage
            });

            saveChatHistory();
            return;
        }

        if (!res.ok) {
            throw new Error('HTTP Error: ' + res.status);
        }

        const data = await res.json();

        removeLoading(loadingId);

        const reply = data.message ||
            'Xin lỗi, không thể xử lý yêu cầu.';

        appendMessage('bot', reply);

        if (data.success) {
            chatHistory.push({
                role: 'assistant',
                content: reply
            });
            saveChatHistory();
        }
    } catch (error) {
        removeLoading(loadingId);

        const errorMessage =
            'Xin lỗi, có lỗi xảy ra. Vui lòng thử lại!';

        appendMessage('bot', errorMessage);

        chatHistory.push({
            role: 'assistant',
            content: errorMessage
        });

        saveChatHistory();

        console.error('Chatbot error:', error);

    } finally {
        sending = false;
    }
}

// Định dạng tin nhắn: **đậm**, [chữ](link)
function escapeChatHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatChatText(text) {
    // Link markdown: [chữ](đường dẫn)
    let html = escapeChatHtml(text).replace(
        /\[([^\]]+)\]\(([^)\s]+)\)/g,
        function (match, label, url) {
            const decodedUrl = url.replace(/&amp;/g, '&');

            // Chỉ chấp nhận link http(s) hoặc đường dẫn nội bộ bắt đầu bằng '/'
            if (!/^(https?:\/\/|\/)/i.test(decodedUrl)) {
                return match;
            }

            const isInternal = decodedUrl.startsWith('/') || decodedUrl.startsWith(window.location.origin);
            const target = isInternal ? '_self' : '_blank';
            const rel = isInternal ? '' : ' rel="noopener noreferrer"';

            return '<a href="' + decodedUrl + '" target="' + target + '"' + rel + ' class="text-pink-600 underline hover:text-pink-700 font-medium">' + label + '</a>';
        }
    );

    // Chữ đậm: **chữ**
    html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');

    // Xuống dòng
    html = html.replace(/\n/g, '<br>');

    return html;
}

// Hiển thị tin nhắn
function appendMessage(role, text, shouldScroll = true) {
    const container = document.getElementById('chatbot-messages');
    const isUser = role === 'user';

    const wrapper = document.createElement('div');

    wrapper.className = isUser
        ? 'flex gap-2 justify-end'
        : 'flex gap-2';

    const bubble = document.createElement('div');

    bubble.className = isUser
        ? 'bg-pink-600 text-white rounded-2xl rounded-tr-sm px-3 py-2 max-w-[85%] text-sm'
        : 'bg-gray-100 rounded-2xl rounded-tl-sm px-3 py-2 max-w-[85%] text-sm text-gray-800';

    const formatted = document.createElement('div');

    if (isUser) {
        formatted.textContent = String(text);
        formatted.style.whiteSpace = 'pre-wrap';
    } else {
        formatted.innerHTML = formatChatText(text);
    }

    bubble.appendChild(formatted);

    if (isUser) {
        wrapper.appendChild(bubble);
    } else {
        const avatar = document.createElement('div');

        avatar.className =
            'w-7 h-7 bg-pink-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1';

        avatar.innerHTML =
            '<i class="fas fa-robot text-pink-600 text-xs"></i>';

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
    }

    container.appendChild(wrapper);
    if (shouldScroll) {
        container.scrollTop = container.scrollHeight;
    }
}

// Hiển thị hiệu ứng loading
function appendLoading() {
    const container = document.getElementById('chatbot-messages');
    const id = 'loading-' + Date.now();
    const div = document.createElement('div');

    div.className = 'flex gap-2';
    div.id = id;

    div.innerHTML = `
        <div class="w-7 h-7 bg-pink-100 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-robot text-pink-600 text-xs"></i>
        </div>
        <div class="bg-gray-100 rounded-2xl rounded-tl-sm px-4 py-3">
            <div class="flex gap-1 items-center">
                <div class="w-2 h-2 bg-pink-400 rounded-full animate-bounce"></div>
                <div class="w-2 h-2 bg-pink-400 rounded-full animate-bounce"
                     style="animation-delay:.15s"></div>
                <div class="w-2 h-2 bg-pink-400 rounded-full animate-bounce"
                     style="animation-delay:.3s"></div>
            </div>
        </div>
    `;

    container.appendChild(div);
    container.scrollTop = container.scrollHeight;

    return id;
}

// Xóa loading
function removeLoading(id) {
    document.getElementById(id)?.remove();
}

// Khôi phục lịch sử khi trang tải xong
document.addEventListener('DOMContentLoaded', function () {
    loadChatHistory();
});


</script>
</body>
</html>
