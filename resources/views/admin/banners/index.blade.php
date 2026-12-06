@extends('admin.layouts.app')
@section('title', 'Banner')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Tổng {{ count($banners) }} banner</p>
    <a href="{{ route('admin.banners.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-700 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Thêm banner
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($banners as $banner)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        {{-- Preview ảnh --}}
        <div class="relative h-40 bg-gray-100">
            @if($banner->image)
                <img src="{{ asset('storage/' . $banner->image) }}"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-300">
                    <i class="fas fa-image text-4xl"></i>
                </div>
            @endif
            <span class="absolute top-2 left-2 bg-black/50 text-white text-xs px-2 py-1 rounded-full">
                {{ $banner->type === 'hero' ? 'Hero Slider' : 'Promotion' }}
            </span>
        </div>
        <div class="p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-medium text-gray-900 text-sm">{{ $banner->title }}</p>
                    @if($banner->subtitle)
                        <p class="text-gray-400 text-xs mt-0.5">{{ $banner->subtitle }}</p>
                    @endif
                </div>
                @if($banner->is_active)
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium flex-shrink-0">Hiện</span>
                @else
                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full font-medium flex-shrink-0">Ẩn</span>
                @endif
            </div>
            <div class="flex gap-2 mt-3">
                <a href="{{ route('admin.banners.edit', $banner) }}"
                   class="flex-1 text-center text-blue-600 text-xs bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-pen mr-1"></i> Sửa
                </a>
                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                      onsubmit="return confirm('Xóa banner này?')" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-full text-red-600 text-xs bg-red-50 px-3 py-1.5 rounded-lg hover:bg-red-100 transition">
                        <i class="fas fa-trash mr-1"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-2 text-center py-16 text-gray-400 bg-white rounded-xl">
        <i class="fas fa-image text-4xl mb-3 block"></i>
        <p>Chưa có banner nào</p>
    </div>
    @endforelse
</div>
@endsection
