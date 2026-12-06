<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập — Beautify Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="text-5xl font-bold text-pink-600">
            Beautify<span class="text-gray-800">Shop</span>
        </a>
        <p class="text-gray-500 text-sm mt-1">Đăng nhập để tiếp tục mua sắm</p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h1 class="text-xl font-bold text-gray-900 mb-6">Đăng nhập</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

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
                           placeholder="Nhập mật khẩu"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 @error('password') border-red-400 @enderror">
                    <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="far fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember --}}
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 accent-pink-600">
                    <span class="text-sm text-gray-600">Ghi nhớ đăng nhập</span>
                </label>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-pink-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-pink-700 transition mt-2">
                Đăng nhập
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="text-pink-600 font-medium hover:underline">Đăng ký ngay</a>
        </p>
    </div>
</div>

<script>
function togglePassword() {
    const input   = document.getElementById('password');
    const icon    = document.getElementById('eyeIcon');
    const isHidden = input.type === 'password';
    input.type    = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'far fa-eye-slash' : 'far fa-eye';
}
</script>

</body>
</html>
