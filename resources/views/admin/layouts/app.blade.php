<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Beautify Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-gray-900 text-white flex flex-col flex-shrink-0">

        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
                ✦ Beautify <span class="text-pink-400">Admin</span>
            </a>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.dashboard') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-chart-pie w-4"></i> Dashboard
            </a>

            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Sản phẩm</p>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.products.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-box w-4"></i> Sản phẩm
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.categories.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-tags w-4"></i> Danh mục
            </a>

            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Bán hàng</p>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.orders.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-shopping-bag w-4"></i> Đơn hàng
            </a>

            <a href="{{ route('admin.coupons.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.coupons.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-ticket w-4"></i> Mã giảm giá
            </a>

            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Nội dung</p>

            <a href="{{ route('admin.banners.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.banners.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-image w-4"></i> Banner
            </a>

            <a href="{{ route('admin.blogs.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.blogs.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-newspaper w-4"></i> Blog
            </a>

            <a href="{{ route('admin.comments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.comments.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-comments w-4"></i> Bình luận blog
            </a>

            <a href="{{ route('admin.reviews.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.reviews.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-star w-4"></i> Đánh giá sản phẩm
            </a>

            <p class="text-gray-500 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Hệ thống</p>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                      {{ request()->routeIs('admin.users.*') ? 'bg-pink-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <i class="fas fa-users w-4"></i> Người dùng
            </a>
        </nav>

        {{-- User info --}}
        <div class="px-4 py-4 border-t border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-pink-600 rounded-full flex items-center justify-center text-sm font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">Quản trị viên</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white transition" title="Đăng xuất">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- NỘI DUNG CHÍNH --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
            <a href="{{ route('home') }}" target="_blank"
               class="text-sm text-pink-600 hover:underline flex items-center gap-1">
                <i class="fas fa-external-link-alt text-xs"></i> Xem website
            </a>
        </header>

        {{-- Flash messages --}}
        @if(session('success'))
            <div id="flash-message" class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2 transition-opacity duration-500">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div id="flash-message" class="mx-6 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2 transition-opacity duration-500">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</div>

<script>
    const flash = document.getElementById('flash-message');
    if (flash) {
        setTimeout(() => {
            flash.classList.add('opacity-0');          // mờ dần trong 0,5 giây
            setTimeout(() => flash.remove(), 3000);     // rồi xóa hẳn khỏi trang
        }, 4000);                                      // chờ 2 giây
    }
</script>

@stack('scripts')
</body>
</html>
