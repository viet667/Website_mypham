<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $blog->title ?? '') }}"
               placeholder="Tiêu đề bài viết"
               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('title') border-red-400 @enderror">
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tóm tắt</label>
        <textarea name="excerpt" rows="2"
                  placeholder="Mô tả ngắn hiển thị ngoài danh sách..."
                  class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nội dung <span class="text-red-500">*</span></label>
        <textarea name="content" rows="12"
                  placeholder="Nội dung bài viết..."
                  class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('content') border-red-400 @enderror">{{ old('content', $blog->content ?? '') }}</textarea>
        @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh thumbnail</label>
        @if(!empty($blog->thumbnail))
            <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                 class="w-32 h-20 object-cover rounded-lg mb-2 border border-gray-200">
        @endif
        <input type="file" name="thumbnail" accept="image/*"
               class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-pink-50 file:text-pink-600 file:font-medium hover:file:bg-pink-100">
    </div>

    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_published" value="1"
               {{ old('is_published', $blog->is_published ?? false) ? 'checked' : '' }}
               class="w-4 h-4 accent-pink-600">
        <span class="text-sm text-gray-700 font-medium">Đăng bài ngay</span>
    </label>
</div>
