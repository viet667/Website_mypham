<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Hiện form đăng nhập
    public function showLogin()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Vui lòng nhập email',
            'email.email'       => 'Email không hợp lệ',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Admin thì vào trang admin, còn lại vào trang chủ
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Đã đăng ký nhận tin bằng email này khi chưa đăng nhập -> tặng mã vào ví
            $redirect = redirect()->intended(route('home'));
            if ($coupon = \App\Models\NewsletterSubscriber::grantWelcomeCouponIfSubscribed(Auth::user())) {
                $redirect->with('success', "Mã {$coupon->code} (quà đăng ký nhận tin) đã được thêm vào ví voucher của bạn!");
            }

            return $redirect;
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email hoặc mật khẩu không đúng']);
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Hiện form đăng ký
    public function showRegister()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Vui lòng nhập họ tên',
            'email.required'     => 'Vui lòng nhập email',
            'email.unique'       => 'Email này đã được sử dụng',
            'password.required'  => 'Vui lòng nhập mật khẩu',
            'password.min'       => 'Mật khẩu ít nhất 6 ký tự',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp',
        ]);

        $user = \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role'     => 'customer',
        ]);

        Auth::login($user);

        // Đã đăng ký nhận tin bằng email này trước đó -> tặng mã vào ví
        $redirect = redirect()->route('home');
        if ($coupon = \App\Models\NewsletterSubscriber::grantWelcomeCouponIfSubscribed($user)) {
            $redirect->with('success', "Mã {$coupon->code} (quà đăng ký nhận tin) đã được thêm vào ví voucher của bạn!");
        }

        return $redirect;
    }
}
