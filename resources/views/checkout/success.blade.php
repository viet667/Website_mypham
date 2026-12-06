@extends('layouts.app')
@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-lg mx-auto text-center">

        {{-- Icon thành công --}}
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-check text-green-500 text-4xl"></i>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Đặt hàng thành công!</h1>
        <p class="text-gray-500 mb-1">Cảm ơn bạn đã mua hàng tại Beautify Shop</p>
        <p class="text-gray-500 text-sm mb-6">
            Mã đơn hàng: <span class="font-bold text-pink-600">{{ $order->order_code }}</span>
        </p>

        {{-- Thông tin đơn --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 text-left mb-6">
            <h2 class="font-semibold text-gray-800 mb-4">Chi tiết đơn hàng</h2>

            <div class="space-y-3 mb-4">
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span class="font-medium">{{ number_format($item->total_price) }}đ</span>
                </div>
                @endforeach
            </div>

            <div class="border-t border-gray-100 pt-3 space-y-2 text-sm">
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

            <div class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600 space-y-1">
                <p><span class="font-medium text-gray-800">Người nhận:</span> {{ $order->receiver_name }}</p>
                <p><span class="font-medium text-gray-800">Điện thoại:</span> {{ $order->receiver_phone }}</p>
                <p><span class="font-medium text-gray-800">Địa chỉ:</span> {{ $order->receiver_address }}</p>
                <p><span class="font-medium text-gray-800">Thanh toán:</span> {{ strtoupper($order->payment_method) }}</p>
            </div>
        </div>

        <div class="flex gap-3 justify-center">
            <a href="{{ route('home') }}"
               class="bg-pink-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-pink-700 transition text-sm">
                <i class="fas fa-home mr-1"></i> Về trang chủ
            </a>
            <a href="{{ route('account.orders') }}"
               class="bg-white border border-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-50 transition text-sm">
                <i class="fas fa-list mr-1"></i> Xem đơn hàng
            </a>
        </div>
    </div>
</div>
@endsection
