@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Thống kê --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-xl p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Tổng đơn hàng</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_orders']) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Doanh thu</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_revenue']) }}đ</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Sản phẩm</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_products']) }}</p>
            </div>
            <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-box text-pink-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Khách hàng</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_users']) }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

</div>

{{-- Đơn hàng gần đây --}}
<div class="bg-white rounded-xl shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Đơn hàng gần đây</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-pink-600 text-sm hover:underline">Xem tất cả</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <th class="px-6 py-3 text-left">Mã đơn</th>
                    <th class="px-6 py-3 text-left">Khách hàng</th>
                    <th class="px-6 py-3 text-left">Tổng tiền</th>
                    <th class="px-6 py-3 text-left">Trạng thái</th>
                    <th class="px-6 py-3 text-left">Ngày đặt</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 font-medium text-pink-600">
                        <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a>
                    </td>
                    <td class="px-6 py-3 text-gray-700">{{ $order->user->name }}</td>
                    <td class="px-6 py-3 font-medium">{{ number_format($order->total) }}đ</td>
                    <td class="px-6 py-3">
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
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$order->status] ?? '' }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Chưa có đơn hàng nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
