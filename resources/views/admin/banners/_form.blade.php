<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}"
               placeholder="VD: Mùa Hè Rực Rỡ"
               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Phụ đề</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}"
               placeholder="VD: Giảm đến 40% kem chống nắng"
               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
            <input type="text" name="link" value="{{ old('link', $banner->link ?? '') }}"
                   placeholder="/san-pham"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Text nút</label>
            <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? '') }}"
                   placeholder="Mua ngay"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Loại banner <span class="text-red-500">*</span></label>
            <select name="type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                <option value="hero"      {{ old('type', $banner->type ?? '') === 'hero'      ? 'selected' : '' }}>Hero Slider (to)</option>
                <option value="promotion" {{ old('type', $banner->type ?? '') === 'promotion' ? 'selected' : '' }}>Promotion (nhỏ)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh banner</label>
        @if(!empty($banner->image))
            <img src="{{ asset('storage/' . $banner->image) }}"
                 class="w-full h-32 object-cover rounded-lg mb-2 border border-gray-200">
        @endif
        <input type="file" name="image" accept="image/*"
               class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-pink-50 file:text-pink-600 file:font-medium hover:file:bg-pink-100">
        <p class="text-gray-400 text-xs mt-1">Khuyến nghị: 1200×480px cho hero, 600×200px cho promotion</p>
    </div>

    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1"
               {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}
               class="w-4 h-4 accent-pink-600">
        <span class="text-sm text-gray-700">Hiển thị</span>
    </label>
</div>
