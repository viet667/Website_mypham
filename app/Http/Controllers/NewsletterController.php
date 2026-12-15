<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        // Error bag riêng để không lẫn với lỗi email của form đăng nhập/đăng ký
        $request->validateWithBag('newsletter', ['email' => 'required|email|max:255'], [
            'email.required' => 'Vui lòng nhập email',
            'email.email'    => 'Email không hợp lệ',
        ]);

        $email = strtolower(trim($request->email));

        $subscriber = NewsletterSubscriber::firstOrCreate(['email' => $email], ['is_active' => true]);
        $isNew = $subscriber->wasRecentlyCreated;
        if (!$isNew && !$subscriber->is_active) {
            // Đăng ký lại sau khi đã hủy
            $subscriber->update(['is_active' => true]);
        }

        $coupon  = NewsletterSubscriber::welcomeCoupon();
        $message = $isNew ? 'Đăng ký nhận tin thành công!' : 'Email này đã đăng ký nhận tin trước đó.';

        // Mã quà tặng đã ngừng/hết hạn/hết lượt -> chỉ báo đăng ký thành công
        if (!$coupon) {
            return $this->backToForm()->with('success', $message);
        }

        if (auth()->check()) {
            // Đã đăng nhập: thêm mã vào ví ngay (mỗi tài khoản chỉ nhận 1 lần)
            $granted = $coupon->grantTo(auth()->id());
            $message .= $granted
                ? " Mã {$coupon->code} đã được thêm vào ví voucher của bạn."
                : " Bạn đã nhận mã {$coupon->code} trước đó rồi.";
        } else {
            // Khách: mã sẽ vào ví khi đăng ký/đăng nhập bằng email này.
            // Không tự cộng cho tài khoản sẵn có ở đây để không lộ email nào đã có tài khoản.
            $message .= " Đăng nhập hoặc đăng ký tài khoản bằng email này để nhận mã {$coupon->code}.";
        }

        return $this->backToForm()
            ->with('success', $message)
            ->with('newsletter_coupon', [
                'code'    => $coupon->code,
                'label'   => $coupon->label,
                'min'     => (float) $coupon->min_order_value,
                'granted' => auth()->check(),
            ]);
    }

    private function backToForm()
    {
        return redirect()->to(strtok(url()->previous(), '#') . '#newsletter');
    }
}
