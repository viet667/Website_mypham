@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        @include('account._sidebar')

        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-sm">

                {{-- Header + filter --}}
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <h2 class="font-semibold text-gray-800">Đơn hàng của tôi</h2>

                        {{-- Filter trạng thái --}}
                        <div class="flex gap-1.5 overflow-x-auto scrollbar-hide">
                            <a href="{{ route('account.orders') }}"
                               class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition
                                      {{ !request('status') ? 'bg-pink-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                Tất cả
                            </a>
                            @foreach(\App\Models\Order::STATUS_LABELS as $val => $label)
                            <a href="{{ route('account.orders', ['status' => $val]) }}"
                               class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition
                                      {{ request('status') === $val ? 'bg-pink-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $label }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Danh sách đơn --}}
                @forelse($orders as $order)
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
                <div class="px-6 py-4 border-b border-gray-50 last:border-0">
                    {{-- Header đơn --}}
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <p class="font-medium text-gray-900 text-sm">{{ $order->order_code }}</p>
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $colors[$order->status] ?? '' }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <p class="text-gray-400 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    {{-- Sản phẩm trong đơn (hiện tối đa 2) --}}
                    <div class="space-y-2 mb-3">
                        @foreach($order->items->take(2) as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gray-50 rounded-lg overflow-hidden flex-shrink-0">
                                @if($item->product_image)
                                    <img src="{{ asset('storage/' . $item->product_image) }}"
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-800 line-clamp-1">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-400">{{ number_format($item->unit_price) }}đ × {{ $item->quantity }}</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900 flex-shrink-0">{{ number_format($item->total_price) }}đ</p>
                        </div>
                        @endforeach

                        @if($order->items->count() > 2)
                        <p class="text-xs text-gray-400 pl-15">
                            và {{ $order->items->count() - 2 }} sản phẩm khác...
                        </p>
                        @endif
                    </div>

                    {{-- Footer đơn --}}
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600">
                            Tổng cộng:
                            <span class="font-bold text-pink-600 text-base ml-1">{{ number_format($order->total) }}đ</span>
                        </p>
                        <a href="{{ route('account.orders.detail', $order->order_code) }}"
                           class="text-sm text-pink-600 border border-pink-600 px-4 py-1.5 rounded-xl hover:bg-pink-600 hover:text-white transition font-medium">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-16 text-gray-400">
                    <i class="fas fa-shopping-bag text-4xl mb-3 block"></i>
                    <p class="font-medium">Chưa có đơn hàng nào</p>
                    <a href="{{ route('products.index') }}"
                       class="mt-4 inline-block text-pink-600 hover:underline text-sm">
                        Mua sắm ngay
                    </a>
                </div>
                @endforelse

                @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-50">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
