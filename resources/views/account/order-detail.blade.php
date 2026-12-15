@extends('layouts.app')
@section('title', 'Đơn hàng ' . $order->order_code)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        @include('account._sidebar')

        <div class="flex-1 space-y-4">

            {{-- Header --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('account.orders') }}"
                   class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="font-bold text-gray-900">Đơn hàng #{{ $order->order_code }}</h1>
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
                <span class="text-sm px-3 py-1 rounded-full font-medium {{ $colors[$order->status] ?? '' }}">
                    {{ $order->status_label }}
                </span>
            </div>

            {{-- Timeline trạng thái --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-5">Trạng thái đơn hàng</h2>
                @php
                    $steps = [
                        ['pending',   'Đặt hàng',    'fas fa-shopping-bag'],
                        ['confirmed', 'Xác nhận',    'fas fa-check'],
                        ['shipping',  'Đang giao',   'fas fa-truck'],
                        ['delivered', 'Đã nhận',     'fas fa-box-open'],
                    ];
                    $statusOrder = ['pending','confirmed','processing','shipping','delivered'];
                    $currentIdx  = array_search($order->status, $statusOrder) ?? 0;
                @endphp
                <div class="flex items-center justify-between relative">
                    {{-- Line --}}
                    <div class="absolute left-0 right-0 top-5 h-0.5 bg-gray-200 z-0"></div>
                    <div class="absolute left-0 top-5 h-0.5 bg-pink-500 z-0 transition-all"
                         style="width: {{ min(($currentIdx / (count($steps)-1)) * 100, 100) }}%"></div>

                    @foreach($steps as $i => [$status, $label, $icon])
                    @php $done = $i <= $currentIdx && !in_array($order->status, ['cancelled','refunded']); @endphp
                    <div class="flex flex-col items-center z-10">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition
                                    {{ $done ? 'bg-pink-600 text-white' : 'bg-gray-100 text-gray-400' }}">
                            <i class="{{ $icon }}"></i>
                        </div>
                        <p class="text-xs mt-2 font-medium {{ $done ? 'text-pink-600' : 'text-gray-400' }}">
                            {{ $label }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Sản phẩm --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-gray-800">Sản phẩm đã đặt</h2>
                    @if($order->status === 'delivered')
                        @php
                            $allReviewed = $order->items->every(fn ($i) => in_array($i->product_id, $reviewedProductIds));
                        @endphp
                        @if(!$allReviewed)
                        <a href="{{ route('account.orders.review', $order->order_code) }}"
                           class="text-sm text-pink-600 border border-pink-600 px-4 py-1.5 rounded-xl hover:bg-pink-600 hover:text-white transition font-medium">
                            <i class="fas fa-star mr-1"></i>Đánh giá ngay
                        </a>
                        @else
                        <span class="text-sm text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Đã đánh giá
                        </span>
                        @endif
                    @endif
                </div>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    @php $reviewed = in_array($item->product_id, $reviewedProductIds); @endphp
                    <div class="flex items-center gap-4 pb-4 border-b border-gray-50 last:border-0 last:pb-0">
                        <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0">
                            @if($item->product_image)
                                <img src="{{ asset('storage/' . $item->product_image) }}"
                                     class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                            <p class="text-gray-400 text-xs mt-0.5">{{ number_format($item->unit_price) }}đ × {{ $item->quantity }}</p>
                            @if($order->status === 'delivered' && $reviewed)
                                <p class="text-xs text-green-600 mt-1"><i class="fas fa-check-circle mr-1"></i>Bạn đã đánh giá sản phẩm này</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">{{ number_format($item->total_price) }}đ</p>
                            @if($order->status === 'delivered' && !$reviewed)
                                <a href="{{ route('account.orders.review', $order->order_code) }}"
                                   class="text-xs text-pink-600 hover:underline mt-1 inline-block">
                                    <i class="fas fa-star mr-0.5"></i>Đánh giá
                                </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Tổng --}}
                <div class="mt-4 pt-4 border-t border-gray-100 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính</span>
                        <span>{{ number_format($order->subtotal) }}đ</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Giảm giá</span>
                        <span>-{{ number_format($order->discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>Phí ship</span>
                        <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee).'đ' : 'Miễn phí' }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-100">
                        <span>Tổng cộng</span>
                        <span class="text-pink-600">{{ number_format($order->total) }}đ</span>
                    </div>
                </div>
            </div>

            {{-- Thông tin giao hàng --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Thông tin giao hàng</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Người nhận</p>
                        <p class="font-medium text-gray-900">{{ $order->receiver_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Số điện thoại</p>
                        <p class="font-medium text-gray-900">{{ $order->receiver_phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-400 text-xs mb-1">Địa chỉ</p>
                        <p class="font-medium text-gray-900">{{ $order->receiver_address }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Phương thức thanh toán</p>
                        <p class="font-medium text-gray-900 uppercase">{{ $order->payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Ngày đặt</p>
                        <p class="font-medium text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($order->note)
                    <div class="md:col-span-2">
                        <p class="text-gray-400 text-xs mb-1">Ghi chú</p>
                        <p class="font-medium text-gray-900">{{ $order->note }}</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
