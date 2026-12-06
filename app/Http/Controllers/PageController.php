<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    private function pages(): array
    {
        return [
            'van-chuyen' => [
                'group' => 'Chính sách',
                'title' => 'Chính sách vận chuyển',
                'sections' => [
                    ['heading' => 'Phạm vi giao hàng', 'text' => 'Beautify Shop giao hàng toàn quốc thông qua các đơn vị vận chuyển đối tác.'],
                    ['heading' => 'Phí vận chuyển', 'items' => [
                        'Đơn hàng từ 500.000đ: miễn phí vận chuyển.',
                        'Đơn hàng dưới 500.000đ: phí vận chuyển 30.000đ.',
                    ]],
                    ['heading' => 'Thời gian giao hàng', 'items' => [
                        'Nội thành: 1 đến 2 ngày làm việc.',
                        'Các tỉnh thành khác: 3 đến 5 ngày làm việc.',
                    ]],
                    ['heading' => 'Kiểm tra hàng', 'text' => 'Khách hàng được kiểm tra bao bì bên ngoài trước khi nhận hàng. Nếu hàng bị rách, móp hoặc sai sản phẩm, vui lòng liên hệ ngay hotline 1800 1234.'],
                ],
            ],
            'doi-tra' => [
                'group' => 'Chính sách',
                'title' => 'Chính sách đổi trả',
                'sections' => [
                    ['heading' => 'Thời hạn đổi trả', 'text' => 'Khách hàng được đổi trả trong vòng 30 ngày kể từ ngày nhận hàng.'],
                    ['heading' => 'Điều kiện đổi trả', 'items' => [
                        'Sản phẩm còn nguyên tem, nhãn, hộp và chưa sử dụng.',
                        'Sản phẩm bị lỗi do nhà sản xuất hoặc hư hỏng trong quá trình vận chuyển.',
                        'Giao sai sản phẩm so với đơn đặt hàng.',
                    ]],
                    ['heading' => 'Hình thức hoàn tiền', 'text' => 'Tiền được hoàn theo phương thức thanh toán ban đầu trong 3 đến 7 ngày làm việc sau khi cửa hàng nhận lại sản phẩm.'],
                ],
            ],
            'bao-mat' => [
                'group' => 'Chính sách',
                'title' => 'Chính sách bảo mật',
                'sections' => [
                    ['heading' => 'Thông tin thu thập', 'text' => 'Chúng tôi thu thập họ tên, email, số điện thoại và địa chỉ giao hàng để xử lý đơn hàng và hỗ trợ khách hàng.'],
                    ['heading' => 'Mục đích sử dụng', 'items' => [
                        'Xác nhận và giao đơn hàng.',
                        'Chăm sóc khách hàng, gửi thông tin khuyến mãi khi khách đồng ý.',
                    ]],
                    ['heading' => 'Cam kết bảo mật', 'text' => 'Mật khẩu được mã hóa. Thông tin cá nhân không được chia sẻ cho bên thứ ba, trừ đơn vị vận chuyển để giao hàng.'],
                ],
            ],
            'dieu-khoan' => [
                'group' => 'Chính sách',
                'title' => 'Điều khoản sử dụng',
                'sections' => [
                    ['heading' => 'Chấp nhận điều khoản', 'text' => 'Khi truy cập và mua hàng tại Beautify Shop, bạn đồng ý tuân thủ các điều khoản dưới đây.'],
                    ['heading' => 'Tài khoản', 'text' => 'Bạn chịu trách nhiệm bảo mật thông tin đăng nhập và mọi hoạt động phát sinh từ tài khoản của mình.'],
                    ['heading' => 'Giá và thông tin sản phẩm', 'text' => 'Giá và tình trạng hàng có thể thay đổi mà không báo trước. Đơn hàng chỉ được xác nhận khi còn đủ hàng.'],
                ],
            ],
            'huong-dan-mua-hang' => [
                'group' => 'Hỗ trợ',
                'title' => 'Hướng dẫn mua hàng',
                'sections' => [
                    ['heading' => 'Các bước đặt hàng', 'items' => [
                        'Tìm sản phẩm bằng thanh tìm kiếm hoặc menu danh mục.',
                        'Nhấn "Thêm vào giỏ" tại sản phẩm muốn mua.',
                        'Vào giỏ hàng, kiểm tra số lượng và nhập mã giảm giá nếu có.',
                        'Nhấn "Tiến hành thanh toán" và đăng nhập nếu chưa đăng nhập.',
                        'Nhập thông tin giao hàng, chọn phương thức thanh toán rồi nhấn "Đặt hàng".',
                    ]],
                    ['heading' => 'Cần tư vấn?', 'text' => 'Bạn có thể dùng chatbot ở góc trái màn hình hoặc gọi hotline 1800 1234.'],
                ],
            ],
            'cau-hoi-thuong-gap' => [
                'group' => 'Hỗ trợ',
                'title' => 'Câu hỏi thường gặp',
                'sections' => [
                    ['heading' => 'Sản phẩm có chính hãng không?', 'text' => 'Tất cả sản phẩm đều chính hãng, có nguồn gốc xuất xứ rõ ràng.'],
                    ['heading' => 'Tôi có thể theo dõi đơn hàng ở đâu?', 'text' => 'Đăng nhập, vào Tài khoản, chọn Đơn hàng để xem trạng thái.'],
                    ['heading' => 'Mã giảm giá dùng như thế nào?', 'text' => 'Nhập mã tại trang giỏ hàng. Mỗi mã có điều kiện về giá trị đơn tối thiểu và thời hạn.'],
                    ['heading' => 'Có những cách thanh toán nào?', 'text' => 'Thanh toán khi nhận hàng (COD), chuyển khoản, MoMo và VNPay.'],
                ],
            ],
        ];
    }

    public function show($slug)
    {
        $pages = $this->pages();
        abort_unless(isset($pages[$slug]), 404);

        return view('pages.show', [
            'page'  => $pages[$slug],
            'slug'  => $slug,
            'pages' => $pages,
        ]);
    }
}
