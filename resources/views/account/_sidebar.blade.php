<aside class="w-full md:w-56 flex-shrink-0">
    <div class="bg-white rounded-2xl shadow-sm p-5">

        {{-- Avatar + tên --}}
        <div class="text-center mb-5 pb-5 border-b border-gray-100">
            <div class="w-14 h-14 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-2">
                <span class="text-pink-600 text-xl font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </span>
            </div>
            <p class="font-semibold text-gray-900 text-sm">{{ auth()->user()->name }}</p>
            <p class="text-gray-400 text-xs mt-0.5">{{ auth()->user()->email }}</p>
        </div>

        {{-- Menu --}}
        <nav class="space-y-1">
            <a href="{{ route('account.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                      {{ request()->routeIs('account.index') ? 'bg-pink-50 text-pink-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fas fa-user w-4"></i> Tài khoản
            </a>
            <a href="{{ route('account.orders') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                      {{ request()->routeIs('account.orders*') ? 'bg-pink-50 text-pink-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fas fa-shopping-bag w-4"></i> Đơn hàng
            </a>
            <a href="{{ route('vouchers.index', ['tab' => 'da-nhan']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                <i class="fas fa-ticket-alt w-4"></i> Voucher của tôi
            </a>
            <a href="{{ route('wishlist.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                      {{ request()->routeIs('wishlist.*') ? 'bg-pink-50 text-pink-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fas fa-heart w-4"></i> Yêu thích
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-red-500 hover:bg-red-50 transition">
                    <i class="fas fa-sign-out-alt w-4"></i> Đăng xuất
                </button>
            </form>
        </nav>
    </div>
</aside>
