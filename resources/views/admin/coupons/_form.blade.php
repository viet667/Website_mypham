<div class="space-y-4">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Mã coupon <span class="text-red-500">*</span>
            </label>
            <input type="text" name="code"
                   value="{{ old('code', $coupon->code ?? '') }}"
                   placeholder="VD: BEAUTY10"
                   {{ isset($coupon) ? 'disabled' : '' }}
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 uppercase {{ isset($coupon) ? 'bg-gray-50 text-gray-400' : '' }} @error('code') border-red-400 @enderror">
            @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
            <input type="text" name="description"
                   value="{{ old('description', $coupon->description ?? '') }}"
                   placeholder="VD: Giảm 10% đơn đầu tiên"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Loại giảm <span class="text-red-500">*</span>
            </label>
            <select name="type"
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>
                    Phần trăm (%)
                </option>
                <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>
                    Số tiền cố định (đ)
                </option>
                <option value="freeship" {{ old('type', $coupon->type ?? '') === 'freeship' ? 'selected' : '' }}>
                    Miễn phí vận chuyển (giá trị 0 = miễn toàn bộ)
                </option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Giá trị <span class="text-red-500">*</span>
            </label>
            <input type="number" name="value"
                   value="{{ old('value', $coupon->value ?? '') }}"
                   placeholder="VD: 10 hoặc 50000"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('value') border-red-400 @enderror">
            @error('value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Đơn tối thiểu (đ)</label>
            <input type="number" name="min_order_value"
                   value="{{ old('min_order_value', $coupon->min_order_value ?? 0) }}"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Giảm tối đa (đ)</label>
            <input type="number" name="max_discount"
                   value="{{ old('max_discount', $coupon->max_discount ?? '') }}"
                   placeholder="Để trống = không giới hạn"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Số lần dùng tối đa</label>
            <input type="number" name="uses_limit"
                   value="{{ old('uses_limit', $coupon->uses_limit ?? '') }}"
                   placeholder="Để trống = không giới hạn"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mỗi user dùng tối đa</label>
            <input type="number" name="per_user_limit"
                   value="{{ old('per_user_limit', $coupon->per_user_limit ?? 1) }}"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ngày hết hạn</label>
        <input type="date" name="expires_at"
               value="{{ old('expires_at', isset($coupon->expires_at) ? $coupon->expires_at->format('Y-m-d') : '') }}"
               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
    </div>

    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1"
               {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}
               class="w-4 h-4 accent-pink-600">
        <span class="text-sm text-gray-700">Kích hoạt mã</span>
    </label>

    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_public" value="1"
               {{ old('is_public', $coupon->is_public ?? true) ? 'checked' : '' }}
               class="w-4 h-4 accent-pink-600">
        <span class="text-sm text-gray-700">Hiển thị trong Kho Voucher</span>
        <span class="text-xs text-gray-400">(bỏ chọn nếu là mã tặng riêng, vd: quà đăng ký nhận tin)</span>
    </label>
</div>
