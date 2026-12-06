<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký — Beautify Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="text-3xl font-bold text-pink-600">
            Beautify<span class="text-gray-800">Shop</span>
        </a>
        <p class="text-gray-500 text-sm mt-1">Tạo tài khoản để mua sắm dễ dàng hơn</p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h1 class="text-xl font-bold text-gray-900 mb-6">Đăng ký</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Họ tên --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Nguyễn Thị Hoa"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 @error('name') border-red-400 @enderror">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="example@email.com"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 @error('email') border-red-400 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                           placeholder="Ít nhất 6 ký tự"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 @error('password') border-red-400 @enderror">
                    <button type="button" onclick="togglePassword('password', 'eye1')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="far fa-eye" id="eye1"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password2"
                           placeholder="Nhập lại mật khẩu"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400">
                    <button type="button" onclick="togglePassword('password2', 'eye2')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="far fa-eye" id="eye2"></i>
                    </button>
                </div>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-pink-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-pink-700 transition mt-2">
                Tạo tài khoản
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="text-pink-600 font-medium hover:underline">Đăng nhập</a>
        </p>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const input   = document.getElementById(inputId);
    const icon    = document.getElementById(iconId);
    const isHidden = input.type === 'password';
    input.type    = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'far fa-eye-slash' : 'far fa-eye';
}
</script>

</body>
</html>
