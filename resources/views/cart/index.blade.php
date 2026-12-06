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
                <h3 class="font-semibold text-gray-800 mb-3">Mã giảm giá</h3>
                <div class="flex gap-2">
                    <input type="text" id="coupon-input"
                           value="{{ $couponCode ?? '' }}"
                           placeholder="Nhập mã..."
                           class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 uppercase">
                    <button onclick="applyCoupon()"
                            class="bg-pink-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-pink-700 transition">
                        Áp dụng
                    </button>
                </div>
                <p id="coupon-msg" class="text-xs mt-2 {{ $couponCode ? 'text-green-600' : 'hidden' }}">
                    @if($couponCode)
                        <i class="fas fa-check-circle mr-1"></i> Đã áp dụng mã <strong>{{ $couponCode }}</strong>
                    @endif
                </p>
            </div>

            {{-- Tổng tiền --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
                <h3 class="font-semibold text-gray-800 mb-4">Tóm tắt đơn hàng</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính</span>
                        <span id="subtotal">{{ number_format($subtotal) }}đ</span>
                    </div>
                    @if($discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Giảm giá</span>
                        <span>-{{ number_format($discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>Phí vận chuyển</span>
                        <span id="shipping-fee">
                            {{ $shippingFee > 0 ? number_format($shippingFee).'đ' : 'Miễn phí' }}
                        </span>
                    </div>
                    @if($shippingFee > 0)
                    <p class="text-xs text-gray-400">
                        Mua thêm <span class="text-pink-600 font-medium">{{ number_format(500000 - $subtotal) }}đ</span>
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

// Áp dụng coupon
async function applyCoupon() {
    const code = document.getElementById('coupon-input').value.trim();
    const msg  = document.getElementById('coupon-msg');
    msg.classList.remove('hidden', 'text-green-600', 'text-red-500');

    if (!code) {
        msg.classList.add('text-red-500');
        msg.textContent = 'Vui lòng nhập mã giảm giá';
        return;
    }

    try {
        const res = await fetch('/coupon/ap-dung', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
            },
            body: JSON.stringify({ code }),
        });
        const data = await res.json();

        if (data.success) {
            msg.classList.add('text-green-600');
            msg.textContent = data.message;
            setTimeout(() => location.reload(), 800);
        } else {
            msg.classList.add('text-red-500');
            msg.textContent = data.message || 'Không áp dụng được mã';
        }
    } catch (e) {
        msg.classList.add('text-red-500');
        msg.textContent = 'Lỗi kết nối, mở F12 xem tab Network';
    }
}
</script>
@endpush
