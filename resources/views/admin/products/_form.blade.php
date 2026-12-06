<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Cột trái: thông tin chính --}}
    <div class="lg:col-span-2 space-y-4">

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Thông tin cơ bản</h3>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                       placeholder="VD: Serum Vitamin C Paula's Choice"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('name') border-red-400 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thương hiệu</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand ?? '') }}"
                           placeholder="VD: CeraVe, Laneige..."
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Xuất xứ</label>
                    <input type="text" name="origin" value="{{ old('origin', $product->origin ?? '') }}"
                           placeholder="VD: Hàn Quốc, Nhật Bản..."
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả ngắn</label>
                <textarea name="short_description" rows="2"
                          placeholder="Mô tả 1-2 dòng hiển thị trong danh sách sản phẩm"
                          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">{{ old('short_description', $product->short_description ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                <textarea name="description" rows="6"
                          placeholder="Mô tả đầy đủ về sản phẩm..."
                          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
        </div>

        {{-- Giá & Tồn kho --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Giá & Tồn kho</h3>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giá gốc <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}"
                           placeholder="299000"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('price') border-red-400 @enderror">
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giá sale</label>
                    <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}"
                           placeholder="Để trống nếu không sale"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('sale_price') border-red-400 @enderror">
                    @error('sale_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tồn kho <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400">
                </div>
            </div>
        </div>


    {{-- Hình ảnh sản phẩm --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-semibold text-gray-700">Hình ảnh sản phẩm</h3>
                <p class="text-xs text-gray-400 mt-1">
                    Quản lý ảnh hiện tại hoặc thêm ảnh mới
                </p>
            </div>
            <span class="text-xs text-gray-400">
                {{ isset($product) ? $product->images->count() : 0 }} ảnh hiện có
            </span>
        </div>

        {{-- Ảnh hiện tại --}}
        @if(isset($product) && $product->images && $product->images->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-5"
                id="currentImages">

                @foreach($product->images as $img)
                    <div class="relative group image-item"
                        data-image-id="{{ $img->id }}">

                        <div class="aspect-square rounded-xl overflow-hidden border
                            {{ $img->is_primary ? 'border-pink-400 ring-2 ring-pink-100' : 'border-gray-200' }}">
                            <img
                                src="{{ asset('storage/' . $img->image_url) }}"
                                alt="Ảnh sản phẩm"
                                class="w-full h-full object-cover">
                        </div>

                        @if($img->is_primary)
                            <span class="absolute top-2 left-2 bg-pink-600 text-white
                                        text-[10px] font-semibold px-2 py-1 rounded-full">
                                <i class="fas fa-star mr-1"></i>Ảnh chính
                            </span>
                        @else
                            <span class="block text-xs text-gray-400 mt-1.5 text-center">
                                Ảnh phụ
                            </span>
                        @endif

                        {{-- Đánh dấu ảnh cần xóa --}}
                        <input type="checkbox"
                            name="delete_image_ids[]"
                            value="{{ $img->id }}"
                            class="hidden delete-image-checkbox">

                        <button type="button"
                                onclick="toggleDeleteImage(this)"
                                class="absolute top-2 right-2 w-8 h-8 rounded-full
                                    bg-white/95 text-red-500 shadow
                                    opacity-100 sm:opacity-0 sm:group-hover:opacity-100
                                    hover:bg-red-500 hover:text-white
                                    transition flex items-center justify-center z-10"
                                title="Xóa ảnh">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>

                        <div class="delete-overlay hidden absolute inset-0 rounded-xl
                                    bg-red-900/50 flex items-center justify-center
                                    pointer-events-none">
                            <span class="bg-white text-red-600 text-xs font-semibold
                                        px-3 py-1.5 rounded-full">
                                Sẽ xóa khi lưu
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Thêm ảnh mới --}}
        <div class="border-2 border-dashed border-pink-200 rounded-xl p-5
                    bg-pink-50/40 hover:bg-pink-50 transition">
            <div class="text-center">
                <div class="w-11 h-11 mx-auto mb-2 rounded-full bg-white
                            flex items-center justify-center text-pink-500 shadow-sm">
                    <i class="fas fa-cloud-upload-alt text-lg"></i>
                </div>

                <p class="text-sm font-medium text-gray-700">
                    Thêm hình ảnh mới
                </p>
                <p class="text-xs text-gray-400 mt-1 mb-3">
                    PNG, JPG, WEBP. Có thể chọn nhiều ảnh cùng lúc.
                </p>

                <label for="newProductImages"
                    class="inline-flex items-center gap-2 px-4 py-2
                            bg-pink-600 text-white text-sm font-medium
                            rounded-lg cursor-pointer hover:bg-pink-700 transition">
                    <i class="fas fa-plus"></i>
                    Chọn ảnh
                </label>

                <input type="file"
                    id="newProductImages"
                    name="images[]"
                    accept="image/*"
                    multiple
                    class="hidden">
            </div>
        </div>

        {{-- Xem trước ảnh mới --}}
        <div id="newImagePreview"
            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-4">
        </div>
    </div>


    </div>

    {{-- Cột phải: phân loại & cài đặt --}}
    <div class="space-y-4">

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Phân loại</h3>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                <select name="category_id"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-pink-400 @error('category_id') border-red-400 @enderror">
                    <option value="">— Chọn danh mục —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->parent ? '↳ ' : '' }}{{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <div class="space-y-1.5 max-h-40 overflow-y-auto">
                    @foreach($tags as $tag)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               {{ in_array($tag->id, old('tags', $product->tags->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}
                               class="w-4 h-4 accent-pink-600">
                        <span class="text-sm text-gray-700">{{ $tag->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Cài đặt</h3>

            <div class="space-y-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                           class="w-4 h-4 accent-pink-600">
                    <span class="text-sm text-gray-700">Đang bán</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                           class="w-4 h-4 accent-pink-600">
                    <span class="text-sm text-gray-700">Sản phẩm nổi bật</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_flash_sale" value="1"
                           {{ old('is_flash_sale', $product->is_flash_sale ?? false) ? 'checked' : '' }}
                           class="w-4 h-4 accent-pink-600" id="flashSaleCheck">
                    <span class="text-sm text-gray-700">Flash Sale</span>
                </label>

                <div id="flashSaleDate" class="{{ old('is_flash_sale', $product->is_flash_sale ?? false) ? '' : 'hidden' }}">
                    <label class="block text-xs text-gray-500 mb-1">Flash sale kết thúc lúc</label>
                    <input type="datetime-local" name="flash_sale_ends_at"
                           value="{{ old('flash_sale_ends_at', isset($product->flash_sale_ends_at) ? $product->flash_sale_ends_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-pink-400">
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
// Hiện/ẩn ô chọn ngày flash sale
document.getElementById('flashSaleCheck').addEventListener('change', function() {
    document.getElementById('flashSaleDate').classList.toggle('hidden', !this.checked);
});

// Đánh dấu ảnh hiện tại cần xóa
function toggleDeleteImage(button) {
    const item = button.closest('.image-item');
    const checkbox = item.querySelector('.delete-image-checkbox');
    const overlay = item.querySelector('.delete-overlay');

    checkbox.checked = !checkbox.checked;

    overlay.classList.toggle('hidden', !checkbox.checked);
    item.classList.toggle('opacity-60', checkbox.checked);

    button.innerHTML = checkbox.checked
        ? '<i class="fas fa-undo text-xs"></i>'
        : '<i class="fas fa-trash-alt text-xs"></i>';

    button.title = checkbox.checked ? 'Hoàn tác' : 'Xóa ảnh';
}

// Chọn và xem trước ảnh mới
const newImageInput = document.getElementById('newProductImages');
const newImagePreview = document.getElementById('newImagePreview');

let selectedImages = [];

if (newImageInput) {
    newImageInput.addEventListener('change', function () {
        selectedImages = [
            ...selectedImages,
            ...Array.from(this.files)
        ];

        updateNewImageInput();
    });
}

function updateNewImageInput() {
    const dataTransfer = new DataTransfer();

    selectedImages.forEach(file => {
        dataTransfer.items.add(file);
    });

    newImageInput.files = dataTransfer.files;
    newImagePreview.innerHTML = '';

    selectedImages.forEach((file, index) => {
        const reader = new FileReader();

        reader.onload = function (event) {
            const item = document.createElement('div');
            item.className = 'relative group';

            const image = document.createElement('img');
            image.src = event.target.result;
            image.className =
                'w-full aspect-square object-cover rounded-xl border-2 border-pink-400 ring-2 ring-pink-100';
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className =
                'absolute top-2 right-2 w-8 h-8 rounded-full bg-white text-red-500 shadow hover:bg-red-500 hover:text-white transition';
            removeButton.innerHTML =
                '<i class="fas fa-times"></i>';

            removeButton.addEventListener('click', function () {
                selectedImages.splice(index, 1);
                updateNewImageInput();
            });

            const name = document.createElement('p');
            name.className = 'text-xs text-gray-500 mt-1 truncate';
            name.textContent = file.name;

            // Nhãn báo ảnh đã được chọn
            const badge = document.createElement('span');
            badge.className =
                'absolute top-2 left-2 bg-pink-600 text-white text-xs px-2 py-1 rounded-full shadow';
            badge.textContent = 'Đã chọn';

            item.appendChild(image);
            item.appendChild(badge);
            item.appendChild(removeButton);
            item.appendChild(name);

            newImagePreview.appendChild(item);
        };

        reader.readAsDataURL(file);
    });
}

</script>
@endpush
