{{-- Tên danh mục --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Tên danh mục <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name"
           value="{{ old('name', $category->name ?? '') }}"
           placeholder="VD: Chăm sóc da mặt"
           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 @error('name') border-red-400 @enderror">
    @error('name')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- Danh mục cha --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục cha</label>
    <select name="parent_id"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400">
        <option value="">— Không có (danh mục gốc) —</option>
        @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Mô tả --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
    <textarea name="description" rows="3"
              placeholder="Mô tả ngắn về danh mục..."
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400">{{ old('description', $category->description ?? '') }}</textarea>
</div>

{{-- Ảnh --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh danh mục</label>
    @if(!empty($category->image))
        <img src="{{ asset('storage/' . $category->image) }}"
             class="w-20 h-20 rounded-lg object-cover mb-2 border border-gray-200">
    @endif
    <input type="file" name="image" accept="image/*"
           class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-pink-50 file:text-pink-600 file:text-sm file:font-medium hover:file:bg-pink-100">
    <p class="text-gray-400 text-xs mt-1">PNG, JPG tối đa 2MB</p>
</div>

{{-- Thứ tự & Trạng thái --}}
<div class="flex gap-4">
    <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự hiển thị</label>
        <input type="number" name="sort_order"
               value="{{ old('sort_order', $category->sort_order ?? 0) }}"
               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400">
    </div>
    <div class="flex-1">
        <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
        <label class="flex items-center gap-2 mt-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                   class="w-4 h-4 accent-pink-600">
            <span class="text-sm text-gray-700">Hiển thị</span>
        </label>
    </div>
</div>
