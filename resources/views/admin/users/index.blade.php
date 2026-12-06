@extends('admin.layouts.app')
@section('title', 'Người dùng')

@section('content')
<form method="GET" class="flex gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Tìm theo tên, email..."
           class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-pink-400 w-72">
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">
        <i class="fas fa-search mr-1"></i> Tìm
    </button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                <th class="px-6 py-3 text-left">Khách hàng</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Số điện thoại</th>
                <th class="px-6 py-3 text-center">Đơn hàng</th>
                <th class="px-6 py-3 text-left">Ngày đăng ký</th>
                <th class="px-6 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center text-pink-600 font-bold text-sm">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-gray-900">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-3 text-gray-600">{{ $user->email }}</td>
                <td class="px-6 py-3 text-gray-600">{{ $user->phone ?? '—' }}</td>
                <td class="px-6 py-3 text-center text-gray-600">{{ $user->orders()->count() }}</td>
                <td class="px-6 py-3 text-gray-500 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-3">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="text-blue-600 text-xs bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('Xóa người dùng này?')">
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
                <td colspan="6" class="px-6 py-10 text-center text-gray-400">Chưa có khách hàng nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-50">
        {{ $users->links() }}
    </div>
</div>
@endsection
