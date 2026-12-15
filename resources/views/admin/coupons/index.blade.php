@extends('admin.layouts.app')
@section('title', 'Mã giảm giá')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Tổng {{ $coupons->total() }} mã</p>
    <a href="{{ route('admin.coupons.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Thêm mã
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-5 py-3 text-left">Mã</th>
                <th class="px-5 py-3 text-left">Loại</th>
                <th class="px-5 py-3 text-right">Giá trị</th>
                <th class="px-5 py-3 text-center">Đã dùng</th>
                <th class="px-5 py-3 text-left">Hết hạn</th>
                <th class="px-5 py-3 text-center">Trạng thái</th>
                <th class="px-5 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($coupons as $coupon)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-5 py-3">
                    <p class="font-mono font-bold text-gray-900">
                        {{ $coupon->code }}
                        @unless($coupon->is_public)
                            <span class="font-sans font-normal text-[11px] bg-purple-100 text-purple-700 px-1.5 py-0.5 rounded ml-1">Mã tặng riêng</span>
                        @endunless
                    </p>
                    @if($coupon->description)
                        <p class="text-gray-400 text-xs">{{ $coupon->description }}</p>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-600">
                    {{ ['percent' => 'Phần trăm', 'fixed' => 'Cố định', 'freeship' => 'Freeship'][$coupon->type] ?? $coupon->type }}
                </td>
                <td class="px-5 py-3 text-right font-medium text-pink-600">
                    @if($coupon->type === 'freeship')
                        {{ $coupon->value > 0 ? 'Ship -' . number_format($coupon->value) . 'đ' : 'Miễn phí ship' }}
                    @else
                        {{ $coupon->type === 'percent'
                            ? $coupon->value . '%'
                            : number_format($coupon->value) . 'đ' }}
                    @endif
                </td>
                <td class="px-5 py-3 text-center text-gray-600">
                    {{ $coupon->uses_count }}
                    @if($coupon->uses_limit)
                        / {{ $coupon->uses_limit }}
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-500 text-xs">
                    @if($coupon->expires_at)
                        <span class="{{ $coupon->expires_at->isPast() ? 'text-red-500' : '' }}">
                            {{ $coupon->expires_at->format('d/m/Y') }}
                        </span>
                    @else
                        Không giới hạn
                    @endif
                </td>
                <td class="px-5 py-3 text-center">
                    @if($coupon->is_active && (!$coupon->expires_at || !$coupon->expires_at->isPast()))
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Hiệu lực</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full font-medium">Hết hạn</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}"
                           class="text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">
                            <i class="fas fa-pen"></i> Sửa
                        </a>
                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                              onsubmit="return confirm('Xóa mã này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 text-xs bg-red-50 px-2 py-1 rounded hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-gray-400">Chưa có mã giảm giá nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-50">
        {{ $coupons->links() }}
    </div>
</div>
@endsection
