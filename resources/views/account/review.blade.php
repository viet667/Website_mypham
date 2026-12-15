@extends('layouts.app')
@section('title', 'Đánh giá sản phẩm')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-6">

        @include('account._sidebar')

        <div class="flex-1 space-y-4">

            {{-- Header --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('account.orders.detail', $order->order_code) }}"
                   class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="font-bold text-gray-900">Đánh giá đơn hàng #{{ $order->order_code }}</h1>
            </div>

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ session('error') }}
                </div>
            @endif

            @php
                $allReviewed = $order->items->every(fn ($i) => in_array($i->product_id, $reviewedProductIds));
            @endphp

            @if($allReviewed)
                <div class="bg-white rounded-2xl shadow-sm p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-green-500 text-2xl"></i>
                    </div>
                    <p class="font-semibold text-gray-900 mb-1">Bạn đã đánh giá tất cả sản phẩm trong đơn này</p>
                    <p class="text-sm text-gray-500">Cảm ơn bạn đã chia sẻ cảm nhận!</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    @php $reviewed = in_array($item->product_id, $reviewedProductIds); @endphp
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0">
                                @if($item->product_image)
                                    <img src="{{ asset('storage/' . $item->product_image) }}"
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                                <p class="text-gray-400 text-xs mt-0.5">{{ number_format($item->unit_price) }}đ × {{ $item->quantity }}</p>
                            </div>
                        </div>

                        @if($reviewed)
                            <div class="bg-green-50 text-green-700 text-sm px-4 py-3 rounded-xl">
                                <i class="fas fa-check-circle mr-1"></i>Bạn đã đánh giá sản phẩm này
                            </div>
                        @else
                            @php $initRating = (int) old('rating', 5); @endphp
                            <form action="{{ route('account.orders.review.submit', $order->order_code) }}" method="POST"
                                  class="star-form" data-rating="{{ $initRating }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Chấm điểm <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                        <button type="button" class="star-btn text-2xl leading-none transition hover:scale-110"
                                                data-star="{{ $i }}">
                                            <i class="fas fa-star text-yellow-400"></i>
                                        </button>
                                        @endfor
                                        <span class="star-label ml-2 text-sm text-gray-500">{{ $initRating }}/5</span>
                                    </div>
                                    <input type="hidden" name="rating" value="{{ $initRating }}">
                                    @error('rating')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nhận xét</label>
                                    <textarea name="comment" rows="3" maxlength="1000"
                                              placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."
                                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('comment') border-red-400 @enderror">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                        class="bg-pink-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-pink-700 transition">
                                    <i class="fas fa-paper-plane mr-1 text-xs"></i>Gửi đánh giá
                                </button>
                            </form>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.star-form').forEach(function (form) {
    const btns  = form.querySelectorAll('.star-btn');
    const input = form.querySelector('input[name="rating"]');
    const label = form.querySelector('.star-label');

    function render(val) {
        btns.forEach(function (btn) {
            const icon = btn.querySelector('i');
            const n    = parseInt(btn.dataset.star);
            icon.className = n <= val ? 'fas fa-star text-yellow-400' : 'far fa-star text-gray-300';
        });
        label.textContent = val + '/5';
        input.value = val;
    }

    btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            render(parseInt(btn.dataset.star));
        });
    });

    render(parseInt(form.dataset.rating) || 5);
});
</script>
@endpush
