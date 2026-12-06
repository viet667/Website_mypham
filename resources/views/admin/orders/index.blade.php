@extends('admin.layouts.app')
@section('title', 'Đơn hàng')

@section('content')

<form method="GET" class="flex gap-3 mb-6 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Tìm mã đơn hàng..."
           class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400 w-56">
    <select name="status" class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400">
        <option value="">Tất cả trạng thái</option>
        @foreach(\App\Models\Order::STATUS_LABELS as $value => $label)
            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">
        <i class="fas fa-search mr-1"></i> Lọc
    </button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-5 py-3 text-left">Mã đơn</th>
                <th class="px-5 py-3 text-left">Khách hàng</th>
                <th class="px-5 py-3 text-right">Tổng tiền</th>
                <th class="px-5 py-3 text-center">Thanh toán</th>
                <th class="px-5 py-3 text-center">Trạng thái</th>
                <th class="px-5 py-3 text-left">Ngày đặt</th>
                <th class="px-5 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            @php
                $colors = [
                    'pending'=>'bg-yellow-100 text-yellow-700','confirmed'=>'bg-blue-100 text-blue-700',
                    'processing'=>'bg-indigo-100 text-indigo-700','shipping'=>'bg-purple-100 text-purple-700',
                    'delivered'=>'bg-green-100 text-green-700','cancelled'=>'bg-red-100 text-red-700',
                    'refunded'=>'bg-gray-100 text-gray-700',
                ];
            @endphp
            <tr class="hover:bg-gray-50 transition">
                <td class="px-5 py-3 font-mono font-medium text-pink-600">{{ $order->order_code }}</td>
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                    <p class="text-gray-400 text-xs">{{ $order->receiver_phone }}</p>
                </td>
                <td class="px-5 py-3 text-right font-medium">{{ number_format($order->total) }}đ</td>
                <td class="px-5 py-3 text-center text-gray-600 uppercase text-xs">{{ $order->payment_method }}</td>
                <td class="px-5 py-3 text-center">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$order->status] ?? '' }}">
                        {{ $order->status_label }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3 text-center">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="text-blue-600 text-xs bg-blue-50 px-3 py-1 rounded hover:bg-blue-100 transition">
                        <i class="fas fa-eye mr-1"></i>Xem
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-gray-400">Chưa có đơn hàng nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-50">
        {{ $orders->links() }}
    </div>
</div>

@endsection
