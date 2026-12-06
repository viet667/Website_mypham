@extends('admin.layouts.app')
@section('title', 'Đơn hàng #' . $order->order_code)

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1 mb-6">
        <i class="fas fa-arrow-left text-xs"></i> Quay lại
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Thông tin đơn + sản phẩm --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Sản phẩm --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-4">Sản phẩm đã đặt</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product_image)
                                <img src="{{ asset('storage/' . $item->product_image) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                            <p class="text-gray-500 text-xs">{{ number_format($item->unit_price) }}đ × {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold text-gray-900">{{ number_format($item->total_price) }}đ</p>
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
                        <span>Phí vận chuyển</span>
                        <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee).'đ' : 'Miễn phí' }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-100">
                        <span>Tổng cộng</span>
                        <span class="text-pink-600">{{ number_format($order->total) }}đ</span>
                    </div>
                </div>
            </div>

            {{-- Thông tin giao hàng --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Thông tin giao hàng</h3>
                <div class="text-sm text-gray-600 space-y-1.5">
                    <p><span class="font-medium text-gray-800">Người nhận:</span> {{ $order->receiver_name }}</p>
                    <p><span class="font-medium text-gray-800">Số điện thoại:</span> {{ $order->receiver_phone }}</p>
                    <p><span class="font-medium text-gray-800">Địa chỉ:</span> {{ $order->receiver_address }}</p>
                    @if($order->note)
                        <p><span class="font-medium text-gray-800">Ghi chú:</span> {{ $order->note }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cột phải: trạng thái --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Trạng thái đơn hàng</h3>
                @php $colors = ['pending'=>'bg-yellow-100 text-yellow-700','confirmed'=>'bg-blue-100 text-blue-700','processing'=>'bg-indigo-100 text-indigo-700','shipping'=>'bg-purple-100 text-purple-700','delivered'=>'bg-green-100 text-green-700','cancelled'=>'bg-red-100 text-red-700','refunded'=>'bg-gray-100 text-gray-700']; @endphp
                <span class="px-3 py-1.5 rounded-full text-sm font-medium {{ $colors[$order->status] ?? '' }}">
                    {{ $order->status_label }}
                </span>

                {{-- Cập nhật trạng thái --}}
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-4">
                    @csrf @method('PUT')
                    <label class="block text-xs text-gray-500 mb-1">Cập nhật trạng thái</label>
                    <select name="status" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400 mb-3">
                        @foreach(\App\Models\Order::STATUS_LABELS as $value => $label)
                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full bg-pink-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition">
                        Cập nhật
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Thông tin thanh toán</h3>
                <div class="text-sm space-y-1.5 text-gray-600">
                    <p><span class="font-medium text-gray-800">Phương thức:</span> {{ strtoupper($order->payment_method) }}</p>
                    <p><span class="font-medium text-gray-800">Ngày đặt:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
