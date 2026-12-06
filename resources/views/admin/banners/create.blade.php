@extends('admin.layouts.app')
@section('title', 'Thêm banner')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.banners.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1 mb-6">
        <i class="fas fa-arrow-left text-xs"></i> Quay lại
    </a>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.banners._form')
            <div class="mt-6 flex gap-3">
                <button type="submit" class="bg-pink-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-pink-700 transition">
                    <i class="fas fa-save mr-1"></i> Lưu banner
                </button>
                <a href="{{ route('admin.banners.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
