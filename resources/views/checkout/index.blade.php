@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Thanh toán</h1>

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-6">

            {{-- CỘT TRÁI: Thông tin giao hàng --}}
            <div class="flex-1 space-y-4">

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="font-semibold text-gray-800 mb-4">Thông tin người nhận</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Họ và tên <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="receiver_name"
                                   value="{{ old('receiver_name', $defaultAddress?->receiver_name ?? auth()->user()->name) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('receiver_name') border-red-400 @enderror">
                            @error('receiver_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Số điện thoại <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="receiver_phone"
                                   value="{{ old('receiver_phone', $defaultAddress?->phone ?? auth()->user()->phone) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('receiver_phone') border-red-400 @enderror">
                            @error('receiver_phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tỉnh / Thành phố <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="province"
                                   value="{{ old('province', $defaultAddress?->province) }}"
                                   placeholder="VD: Hà Nội"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('province') border-red-400 @enderror">
                            @error('province')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Quận / Huyện <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="district"
                                   value="{{ old('district', $defaultAddress?->district) }}"
                                   placeholder="VD: Cầu Giấy"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('district') border-red-400 @enderror">
                            @error('district')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Phường / Xã <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="ward"
                                   value="{{ old('ward', $defaultAddress?->ward) }}"
                                   placeholder="VD: Dịch Vọng"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('ward') border-red-400 @enderror">
                            @error('ward')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Số nhà, tên đường <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="address_detail"
                                   value="{{ old('address_detail', $defaultAddress?->detail) }}"
                                   placeholder="VD: 123 Xuân Thủy"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('address_detail') border-red-400 @enderror">
                            @error('address_detail')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú đơn hàng</label>
                        <textarea name="note" rows="2"
                                  placeholder="Ghi chú cho người giao hàng..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">{{ old('note') }}</textarea>
                    </div>
                </div>

                {{-- Phương thức thanh toán --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h2 class="font-semibold text-gray-800 mb-4">Phương thức thanh toán</h2>
                    <div class="space-y-3">
                        @foreach([
                            ['cod',           'fas fa-money-bill-wave', 'text-green-600', 'Thanh toán khi nhận hàng (COD)',  'Trả tiền mặt khi nhận được hàng'],
                            ['bank_transfer', 'fas fa-university',      'text-blue-600',  'Chuyển khoản ngân hàng',          'Chuyển khoản trước, giao hàng sau'],
                            ['momo',          'fas fa-mobile-alt',      'text-pink-600',  'Ví MoMo',                         'Thanh toán qua ví điện tử MoMo'],
                            ['vnpay',         'fas fa-credit-card',     'text-indigo-600','VNPay',                           'Thanh toán qua cổng VNPay'],
                        ] as [$val, $icon, $color, $label, $desc])
                        <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-pink-400 transition has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            <input type="radio" name="payment_method" value="{{ $val }}"
                                   {{ old('payment_method', 'cod') === $val ? 'checked' : '' }}
                                   class="accent-pink-600">
                            <i class="{{ $icon }} {{ $color }} text-lg w-6"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $label }}</p>
                                <p class="text-xs text-gray-400">{{ $desc }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- CỘT PHẢI: Tóm tắt đơn hàng --}}
            <div class="w-full lg:w-80 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm p-5 sticky top-24">
                    <h2 class="font-semibold text-gray-800 mb-4">Đơn hàng của bạn</h2>

                    {{-- Danh sách sản phẩm --}}
                    <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                        @foreach($items as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-50 flex-shrink-0 relative">
                                @if($item['product']->primaryImage)
                                    <img src="{{ asset('storage/' . $item['product']->primaryImage->image_url) }}"
                                         class="w-full h-full object-cover">
                                @endif
                                <span class="absolute -top-1 -right-1 bg-pink-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                                    {{ $item['quantity'] }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-800 font-medium line-clamp-1">{{ $item['product']->name }}</p>
                                <p class="text-xs text-gray-400">{{ number_format($item['price']) }}đ</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900 flex-shrink-0">
                                {{ number_format($item['total_price']) }}đ
                            </p>
                        </div>
                        @endforeach
                    </div>

                    {{-- Tổng tiền --}}
                    <div class="border-t border-gray-100 pt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Tạm tính</span>
                            <span>{{ number_format($subtotal) }}đ</span>
                        </div>
                        @php $baseShippingFee = \App\Models\Coupon::baseShippingFee($subtotal); @endphp
                        @if($coupons)
                        <div class="flex justify-between text-gray-600">
                            <span>Voucher</span>
                            <span class="font-mono text-pink-600">{{ collect($coupons)->pluck('code')->implode(', ') }}</span>
                        </div>
                        @endif
                        @if($discount > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Giảm giá</span>
                            <span>-{{ number_format($discount) }}đ</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-gray-600">
                            <span>Phí ship</span>
                            <span>
                                @if($shippingFee < $baseShippingFee)
                                    <span class="line-through text-gray-400 mr-1">{{ number_format($baseShippingFee) }}đ</span>
                                @endif
                                {{ $shippingFee > 0 ? number_format($shippingFee).'đ' : 'Miễn phí' }}
                            </span>
                        </div>
                        <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-100">
                            <span>Tổng cộng</span>
                            <span class="text-pink-600">{{ number_format($total) }}đ</span>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full mt-5 bg-pink-600 text-white py-3.5 rounded-xl font-semibold hover:bg-pink-700 transition flex items-center justify-center gap-2">
                        <i class="fas fa-lock text-sm"></i> Đặt hàng
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-3">
                        <i class="fas fa-shield-alt mr-1"></i>Thông tin được bảo mật tuyệt đối
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
