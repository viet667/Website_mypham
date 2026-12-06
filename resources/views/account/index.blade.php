@extends('layouts.app')
@section('title', 'Tài khoản của tôi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        {{-- SIDEBAR --}}
        @include('account._sidebar')

        {{-- NỘI DUNG CHÍNH --}}
        <div class="flex-1 space-y-4">

            {{-- Thông tin cá nhân --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-5">Thông tin cá nhân</h2>

                <form action="{{ route('account.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                   class="w-full border border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="0901234567"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                        </div>
                    </div>
                    <button type="submit"
                            class="bg-pink-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-pink-700 transition">
                        Lưu thay đổi
                    </button>
                </form>
            </div>

            {{-- Đổi mật khẩu --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-5">Đổi mật khẩu</h2>

                <form action="{{ route('account.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('current_password') border-red-400 @enderror">
                            @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới</label>
                            <input type="password" name="password"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('password') border-red-400 @enderror">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                        </div>
                    </div>
                    <button type="submit"
                            class="bg-gray-800 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-700 transition">
                        Đổi mật khẩu
                    </button>
                </form>
            </div>

            {{-- Đơn hàng gần đây --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-gray-800">Đơn hàng gần đây</h2>
                    <a href="{{ route('account.orders') }}" class="text-pink-600 text-sm hover:underline">Xem tất cả</a>
                </div>

                @forelse($recentOrders as $order)
                @php
                    $colors = [
                        'pending'    => 'bg-yellow-100 text-yellow-700',
                        'confirmed'  => 'bg-blue-100 text-blue-700',
                        'processing' => 'bg-indigo-100 text-indigo-700',
                        'shipping'   => 'bg-purple-100 text-purple-700',
                        'delivered'  => 'bg-green-100 text-green-700',
                        'cancelled'  => 'bg-red-100 text-red-700',
                        'refunded'   => 'bg-gray-100 text-gray-700',
                    ];
                @endphp
                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="font-medium text-sm text-gray-900">{{ $order->order_code }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-pink-600 text-sm">{{ number_format($order->total) }}đ</p>
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $colors[$order->status] ?? '' }}">
                            {{ $order->status_label }}
                        </span>
                    </div>
                    <a href="{{ route('account.orders.detail', $order->order_code) }}"
                       class="ml-4 text-gray-400 hover:text-pink-600 transition">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
                @empty
                <p class="text-gray-400 text-sm text-center py-6">Chưa có đơn hàng nào</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
