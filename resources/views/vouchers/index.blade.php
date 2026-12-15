@extends('layouts.app')
@section('title', 'Voucher')

@section('content')
<div class="container mx-auto px-4 py-10">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Kho Voucher</h1>
        <p class="text-gray-500">Nhận voucher để dùng khi thanh toán. Mỗi voucher chỉ nhận được 1 lần.</p>
    </div>

    {{-- Tabs --}}
    @auth
    <div class="flex justify-center gap-2 mb-8">
        <a href="{{ route('vouchers.index') }}"
           class="px-5 py-2 rounded-full text-sm font-medium transition {{ $tab === 'tat-ca' ? 'bg-pink-600 text-white' : 'bg-white text-gray-600 hover:bg-pink-50' }}">
            Tất cả voucher
        </a>
        <a href="{{ route('vouchers.index', ['tab' => 'da-nhan']) }}"
           class="px-5 py-2 rounded-full text-sm font-medium transition {{ $tab === 'da-nhan' ? 'bg-pink-600 text-white' : 'bg-white text-gray-600 hover:bg-pink-50' }}">
            Voucher của tôi <span class="opacity-75">({{ count($claimedIds) }})</span>
        </a>
    </div>
    @else
    <div class="max-w-xl mx-auto mb-8 bg-pink-50 text-pink-700 text-sm rounded-xl px-4 py-3 text-center">
        <i class="fas fa-info-circle mr-1"></i>
        <a href="{{ route('login') }}" class="font-semibold underline">Đăng nhập</a> để nhận và sử dụng voucher.
    </div>
    @endauth

    @if($coupons->isNotEmpty())
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($coupons as $coupon)
            @php
                $dim = in_array($coupon->status, ['used', 'exhausted', 'expired']);
                $isShip = $coupon->type === 'freeship';
            @endphp
            <div class="flex bg-white rounded-2xl shadow-sm overflow-hidden {{ $dim ? 'opacity-60' : '' }}">
                {{-- Cột trái --}}
                <div class="w-28 flex-shrink-0 flex flex-col items-center justify-center text-white p-3 text-center
                            {{ $isShip ? 'bg-gradient-to-br from-teal-500 to-emerald-500' : 'bg-gradient-to-br from-pink-500 to-rose-500' }}">
                    <i class="fas {{ $isShip ? 'fa-shipping-fast' : 'fa-ticket-alt' }} text-2xl mb-1"></i>
                    <span class="text-xs font-semibold uppercase">{{ $isShip ? 'Freeship' : 'Giảm giá' }}</span>
                </div>

                {{-- Nội dung --}}
                <div class="flex-1 p-4 border-l-2 border-dashed border-gray-200 min-w-0">
                    <p class="font-bold text-gray-900">{{ $coupon->label }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Đơn tối thiểu {{ number_format($coupon->min_order_value) }}đ
                    </p>
                    @if($coupon->description)
                        <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $coupon->description }}</p>
                    @endif

                    <div class="flex items-end justify-between gap-2 mt-3">
                        <div class="text-xs text-gray-400 space-y-0.5">
                            <p class="font-mono font-semibold text-gray-600">{{ $coupon->code }}</p>
                            <p>
                                @if($coupon->expires_at)
                                    HSD: {{ $coupon->expires_at->format('d/m/Y') }}
                                @else
                                    Không giới hạn thời gian
                                @endif
                            </p>
                            @if($coupon->uses_limit && !$dim)
                                <p>Còn {{ max(0, $coupon->uses_limit - $coupon->uses_count) }} lượt</p>
                            @endif
                        </div>

                        @switch($coupon->status)
                            @case('available')
                                @auth
                                    <button onclick="claimVoucher(this, {{ $coupon->id }})"
                                            class="bg-pink-600 text-white text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-pink-700 transition flex-shrink-0">
                                        Nhận
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="bg-pink-600 text-white text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-pink-700 transition flex-shrink-0">
                                        Nhận
                                    </a>
                                @endauth
                                @break
                            @case('claimed')
                                <a href="{{ route('cart.index') }}"
                                   class="border border-pink-600 text-pink-600 text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-pink-50 transition flex-shrink-0">
                                    Dùng ngay
                                </a>
                                @break
                            @case('used')
                                <span class="text-sm text-gray-500 flex-shrink-0">Đã dùng</span>
                                @break
                            @case('exhausted')
                                <span class="text-sm text-gray-500 flex-shrink-0">Hết lượt</span>
                                @break
                            @default
                                <span class="text-sm text-gray-500 flex-shrink-0">Hết hạn</span>
                        @endswitch
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <i class="fas fa-ticket-alt text-5xl mb-3"></i>
        <p>{{ $tab === 'da-nhan' ? 'Bạn chưa nhận voucher nào' : 'Hiện chưa có voucher nào' }}</p>
        @if($tab === 'da-nhan')
            <a href="{{ route('vouchers.index') }}" class="inline-block mt-3 text-pink-600 font-medium hover:underline">Xem voucher đang có</a>
        @endif
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
async function claimVoucher(btn, id) {
    btn.disabled = true;
    try {
        const res = await fetch(`/voucher/${id}/nhan`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        // Chưa đăng nhập / hết phiên: middleware auth trả 401 hoặc redirect về trang đăng nhập
        if (res.status === 401 || res.redirected) return location.href = '{{ route('login') }}';
        if (res.status === 429) {
            btn.disabled = false;
            return showToast('Bạn thao tác quá nhanh, thử lại sau ít phút', 'error');
        }
        const data = await res.json();
        showToast(data.message, data.success ? 'success' : 'error');

        if (data.success || data.message.includes('đã nhận')) {
            btn.outerHTML = `<a href="{{ route('cart.index') }}"
                class="border border-pink-600 text-pink-600 text-sm font-medium px-4 py-1.5 rounded-lg hover:bg-pink-50 transition flex-shrink-0">Dùng ngay</a>`;
        } else {
            btn.disabled = false;
        }
    } catch (e) {
        btn.disabled = false;
        showToast('Lỗi kết nối, vui lòng thử lại', 'error');
    }
}
</script>
@endpush
