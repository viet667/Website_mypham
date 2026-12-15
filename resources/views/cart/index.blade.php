@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Giỏ hàng</h1>

    @if(count($items) > 0)
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- DANH SÁCH SẢN PHẨM --}}
        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 bg-gray-50 text-xs text-gray-500 uppercase font-medium">
                    <div class="col-span-6">Sản phẩm</div>
                    <div class="col-span-2 text-center">Đơn giá</div>
                    <div class="col-span-2 text-center">Số lượng</div>
                    <div class="col-span-2 text-center">Thành tiền</div>
                </div>

                {{-- Items --}}
                <div id="cart-items">
                    @foreach($items as $item)
                    <div class="cart-item grid grid-cols-12 gap-4 px-6 py-4 border-b border-gray-50 items-center"
                         data-id="{{ $item['product']->id }}">

                        {{-- Ảnh + tên --}}
                        <div class="col-span-12 md:col-span-6 flex items-center gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0">
                                @if($item['product']->primaryImage)
                                    <img src="{{ asset('storage/' . $item['product']->primaryImage->image_url) }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-image text-gray-200 text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('products.show', $item['product']->slug) }}"
                                   class="font-medium text-gray-900 text-sm hover:text-pink-600 transition line-clamp-2">
                                    {{ $item['product']->name }}
                                </a>
                                @if($item['product']->brand)
                                    <p class="text-gray-400 text-xs mt-0.5">{{ $item['product']->brand }}</p>
                                @endif
                                {{-- Nút xóa mobile --}}
                                <button onclick="removeItem({{ $item['product']->id }})"
                                        class="text-red-400 text-xs hover:text-red-600 transition mt-1 md:hidden">
                                    <i class="fas fa-trash mr-1"></i>Xóa
                                </button>
                            </div>
                        </div>

                        {{-- Đơn giá --}}
                        <div class="col-span-4 md:col-span-2 text-center">
                            <span class="text-pink-600 font-medium text-sm">{{ number_format($item['price']) }}đ</span>
                        </div>

                        {{-- Số lượng --}}
                        <div class="col-span-4 md:col-span-2 flex items-center justify-center">
                            <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                                <button onclick="updateQty({{ $item['product']->id }}, -1)"
                                        class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition">−</button>
                                <span class="item-qty w-8 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                                <button onclick="updateQty({{ $item['product']->id }}, 1)"
                                        class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition">+</button>
                            </div>
                        </div>

                        {{-- Thành tiền + xóa --}}
                        <div class="col-span-4 md:col-span-2 text-center">
                            <p class="item-total font-bold text-gray-900 text-sm">{{ number_format($item['total_price']) }}đ</p>
                            <button onclick="removeItem({{ $item['product']->id }})"
                                    class="hidden md:block text-red-400 text-xs hover:text-red-600 transition mt-1 mx-auto">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                    </div>
                    @endforeach
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 flex justify-between items-center">
                    <a href="{{ route('products.index') }}"
                       class="text-pink-600 text-sm hover:underline flex items-center gap-1">
                        <i class="fas fa-arrow-left text-xs"></i> Tiếp tục mua sắm
                    </a>
                    <button onclick="clearCart()"
                            class="text-gray-400 text-sm hover:text-red-500 transition">
                        <i class="fas fa-trash mr-1"></i> Xóa tất cả
                    </button>
                </div>
            </div>
        </div>

        {{-- ĐƠN HÀNG --}}
        <div class="w-full lg:w-80 flex-shrink-0">

            {{-- Mã giảm giá --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-800">Voucher</h3>
                    <a href="{{ route('vouchers.index') }}" class="text-xs text-pink-600 hover:underline">
                        Nhận thêm voucher <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

                @guest
                    <p class="text-sm text-gray-500">
                        <a href="{{ route('login') }}" class="text-pink-600 font-medium hover:underline">Đăng nhập</a>
                        để dùng voucher.
                    </p>
                @else
                    @php
                        $groups = [
                            'product'  => ['title' => 'Voucher giảm giá',  'icon' => 'fa-ticket-alt text-pink-500'],
                            'shipping' => ['title' => 'Voucher freeship', 'icon' => 'fa-shipping-fast text-teal-500'],
                        ];
                    @endphp

                    @if(collect($myCoupons)->flatten()->isEmpty() && empty($couponErrors))
                        <p class="text-sm text-gray-500">
                            Bạn chưa có voucher nào.
                            <a href="{{ route('vouchers.index') }}" class="text-pink-600 font-medium hover:underline">Nhận voucher</a>
                        </p>
                    @endif

                    @foreach($groups as $slot => $group)
                        @continue($myCoupons[$slot]->isEmpty() && empty($couponErrors[$slot]))

                        <div class="mb-4 last:mb-0">
                            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">
                                <i class="fas {{ $group['icon'] }} mr-1"></i> {{ $group['title'] }}
                            </p>

                            {{-- Voucher đang chọn nhưng không còn dùng được --}}
                            @if(!empty($couponErrors[$slot]))
                                <div class="bg-amber-50 text-amber-700 text-xs rounded-lg px-3 py-2 mb-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    @isset($coupons[$slot])
                                        Voucher <strong>{{ $coupons[$slot]->code }}</strong> chưa được áp dụng:
                                    @endisset
                                    {{ $couponErrors[$slot] }}
                                </div>
                            @endif

                            <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                                @foreach($myCoupons[$slot] as $c)
                                    @php $selected = in_array($c->id, $selectedIds); @endphp
                                    <div class="border rounded-xl p-3 text-sm transition
                                                {{ $selected ? 'border-pink-500 bg-pink-50' : 'border-gray-200' }}
                                                {{ $c->reason && !$selected ? 'opacity-60' : '' }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-900">{{ $c->label }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5">
                                                    <span class="font-mono">{{ $c->code }}</span>
                                                    · Đơn từ {{ number_format($c->min_order_value) }}đ
                                                    @if($c->expires_at) · HSD {{ $c->expires_at->format('d/m') }} @endif
                                                </p>
                                            </div>
                                            @if($selected)
                                                <button onclick="removeCoupon('{{ $c->code }}')"
                                                        class="text-xs text-gray-500 hover:text-red-500 flex-shrink-0">
                                                    Bỏ chọn
                                                </button>
                                            @elseif(!$c->reason)
                                                <button onclick="applyCoupon('{{ $c->code }}', this)"
                                                        class="text-xs bg-pink-600 text-white px-3 py-1 rounded-lg hover:bg-pink-700 flex-shrink-0">
                                                    {{ isset($coupons[$slot]) ? 'Đổi' : 'Dùng' }}
                                                </button>
                                            @endif
                                        </div>
                                        @if($c->reason)
                                            <p class="text-xs text-amber-600 mt-1">{{ $c->reason }}</p>
                                        @elseif($selected)
                                            <p class="text-xs text-green-600 mt-1"><i class="fas fa-check-circle mr-1"></i>Đang áp dụng</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endguest
            </div>

            {{-- Tổng tiền --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
                <h3 class="font-semibold text-gray-800 mb-4">Tóm tắt đơn hàng</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính</span>
                        <span id="subtotal">{{ number_format($subtotal) }}đ</span>
                    </div>
                    @php $baseShippingFee = \App\Models\Coupon::baseShippingFee($subtotal); @endphp
                    @if($discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Giảm giá ({{ $coupons['product']->code }})</span>
                        <span>-{{ number_format($discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>Phí vận chuyển</span>
                        <span id="shipping-fee">
                            @if($shippingFee < $baseShippingFee)
                                <span class="line-through text-gray-400 mr-1">{{ number_format($baseShippingFee) }}đ</span>
                            @endif
                            {{ $shippingFee > 0 ? number_format($shippingFee).'đ' : 'Miễn phí' }}
                        </span>
                    </div>
                    @if($baseShippingFee > 0)
                    <p class="text-xs text-gray-400">
                        Mua thêm <span class="text-pink-600 font-medium">{{ number_format(\App\Models\Coupon::FREE_SHIP_THRESHOLD - $subtotal) }}đ</span>
                        để được miễn phí ship
                    </p>
                    @endif
                    <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900">
                        <span>Tổng cộng</span>
                        <span class="text-pink-600 text-lg" id="total">{{ number_format($total) }}đ</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('checkout.index') }}"
               class="block w-full bg-pink-600 text-white text-center py-3.5 rounded-xl font-semibold hover:bg-pink-700 transition">
                Tiến hành thanh toán <i class="fas fa-arrow-right ml-1 text-sm"></i>
            </a>
        </div>
    </div>

    @else
    {{-- Giỏ trống --}}
    <div class="text-center py-20">
        <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-shopping-bag text-pink-300 text-4xl"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Giỏ hàng trống</h2>
        <p class="text-gray-400 text-sm mb-6">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 bg-pink-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-pink-700 transition">
            <i class="fas fa-shopping-bag"></i> Mua sắm ngay
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>

// Cập nhật số lượng
async function updateQty(id, delta) {
    const row     = document.querySelector(`.cart-item[data-id="${id}"]`);
    const qtyEl   = row.querySelector('.item-qty');
    const current = parseInt(qtyEl.textContent);
    const newQty  = current + delta;
    if (newQty < 1) return;

    const res  = await fetch(`/gio-hang/cap-nhat/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ quantity: newQty }),
    });
    const data = await res.json();

    if (data.success) {
        qtyEl.textContent = newQty;
        // Reload để cập nhật tổng tiền
        location.reload();
    } else {
        showToast(data.message, 'error');
    }
}

// Xóa 1 sản phẩm
async function removeItem(id) {
    const res  = await fetch(`/gio-hang/xoa/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF },
    });
    const data = await res.json();
    if (data.success) location.reload();
}

// Xóa tất cả
async function clearCart() {
    if (!confirm('Xóa tất cả sản phẩm trong giỏ?')) return;
    const res  = await fetch('/gio-hang/xoa-het', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF },
    });
    const data = await res.json();
    if (data.success) location.reload();
}

// Chọn voucher đã nhận
async function applyCoupon(code, btn) {
    if (btn) btn.disabled = true;
    await voucherRequest('{{ route('coupon.apply') }}', { code }, btn);
}

// Bỏ chọn voucher
async function removeCoupon(code) {
    await voucherRequest('{{ route('coupon.remove') }}', { code });
}

async function voucherRequest(url, body, btn) {
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
            },
            body: JSON.stringify(body),
        });
        // Chưa đăng nhập / hết phiên: middleware auth trả 401 hoặc redirect về trang đăng nhập
        if (res.status === 401 || res.redirected) return location.href = '{{ route('login') }}';
        const data = await res.json();
        showToast(data.message, data.success ? 'success' : 'error');
        if (data.success) setTimeout(() => location.reload(), 600);
        else if (btn) btn.disabled = false;
    } catch (e) {
        if (btn) btn.disabled = false;
        showToast('Lỗi kết nối, vui lòng thử lại', 'error');
    }
}
</script>
@endpush
