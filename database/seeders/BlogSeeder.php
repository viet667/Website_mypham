<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Seed các bài viết blog làm đẹp mẫu.
     * Dùng updateOrCreate theo slug nên chạy lại nhiều lần vẫn an toàn.
     */
    public function run(): void
    {
        $author = User::where('role', 'admin')->first() ?? User::first();

        if (!$author) {
            $this->command?->warn('Chưa có user nào trong DB, bỏ qua BlogSeeder.');
            return;
        }

        $blogs = [
            [
                'title'   => '5 bước dưỡng da buổi tối cho làn da căng bóng',
                'excerpt' => 'Quy trình dưỡng da ban đêm đúng chuẩn giúp da phục hồi, cấp ẩm và giảm thâm sau 4 tuần.',
                'days'    => 1,
                'content' => <<<'HTML'
<p>Ban đêm là khoảng thời gian vàng để da tái tạo. Chỉ cần một quy trình đơn giản, đều đặn mỗi tối sẽ giúp làn da căng bóng rõ rệt.</p>
<h2>1. Tẩy trang</h2>
<p>Dùng nước tẩy trang dịu nhẹ để loại bỏ kem chống nắng, lớp trang điểm trước khi rửa mặt. Đây là bước quan trọng nhất nếu bạn không muốn lỗ chân lông bị tắc.</p>
<h2>2. Rửa mặt</h2>
<p>Chọn sữa rửa mặt có độ pH cân bằng, massage nhẹ nhàng trong 30 giây rồi rửa lại bằng nước ấm.</p>
<h2>3. Cân bằng ẩm</h2>
<p>Thoa toner hoặc nước hoa hồng để da sẵn sàng hấp thụ dưỡng chất ở các bước sau.</p>
<h2>4. Tinh chất đặc trị</h2>
<p>Buổi tối có thể dùng serum chứa vitamin C hoặc niacinamide xen kẽ ngày chẵn - ngày lẻ để da không bị kích ứng.</p>
<h2>5. Khóa ẩm</h2>
<p>Bước cuối là kem dưỡng ẩm để khóa toàn bộ dưỡng chất, giúp da mềm mịn khi thức dậy.</p>
<p>Kiên trì 4 tuần bạn sẽ thấy làn da sáng và đều màu hơn đáng kể.</p>
HTML,
            ],
            [
                'title'   => 'Chọn kem chống nắng phù hợp cho da dầu mụn',
                'excerpt' => 'Da dầu mụn không cần tránh kem chống nắng, chỉ cần chọn đúng loại kết cấu nhẹ, không gây bí da.',
                'days'    => 3,
                'content' => <<<'HTML'
<p>Nhiều người nghĩ da dầu mụn phải tránh kem chống nắng vì sợ bết dính. Thực tế, chọn đúng sản phẩm sẽ giúp da khỏe hơn mỗi ngày.</p>
<h2>Tiêu chí lựa chọn</h2>
<ul>
<li>Kết cấu gel hoặc sữa lỏng, thấm nhanh.</li>
<li>Nhãn "non-comedogenic" - không gây bít tắc lỗ chân lông.</li>
<li>Phổ rộng SPF 50+ / PA++++.</li>
<li>Không chứa cồn khô hoặc dầu khoáng nặng.</li>
</ul>
<h2>Cách thoa đúng</h2>
<p>Thoa khoảng 2 đốt ngón tay cho cả mặt và cổ, thoa lại mỗi 3-4 tiếng nếu hoạt động ngoài trời.</p>
<p>Nhớ tẩy trang kỹ cuối ngày để tránh gây mụn ẩn.</p>
HTML,
            ],
            [
                'title'   => 'Vitamin C - Nên dùng buổi sáng hay buổi tối?',
                'excerpt' => 'Giải đáp thắc mắc phổ biến nhất về thời điểm sử dụng serum vitamin C để phát huy tối đa công dụng.',
                'days'    => 5,
                'content' => <<<'HTML'
<p>Vitamin C là hoạt chất chống oxy hóa mạnh, giúp sáng da, mờ thâm và hỗ trợ sản sinh collagen.</p>
<h2>Dùng buổi sáng</h2>
<p>Đây là lựa chọn được nhiều chuyên gia khuyên dùng vì vitamin C giúp tăng cường hiệu quả chống nắng, bảo vệ da trước gốc tự do.</p>
<h2>Dùng buổi tối</h2>
<p>Nếu da bạn nhạy cảm với vitamin C hoặc đang dùng retinol xen kẽ thì nên dùng buổi tối để tránh kích ứng.</p>
<h2>Lưu ý</h2>
<p>Luôn bắt đầu với nồng độ thấp (10%) và tăng dần. Bảo quản nơi khô mát, tránh ánh sáng trực tiếp.</p>
HTML,
            ],
            [
                'title'   => 'Mẹo trang điểm tự nhiên cho ngày đi làm',
                'excerpt' => 'Lớp trang điểm mỏng nhẹ, tươi tắn giúp bạn tự tin suốt cả ngày dài mà vẫn giữ da thông thoáng.',
                'days'    => 8,
                'content' => <<<'HTML'
<p>Trang điểm đi làm không cần quá cầu kỳ, chỉ cần tập trung vào làn da, hàng lông mày và một chút son là đủ.</p>
<h2>Chuẩn bị da</h2>
<p>Dưỡng ẩm trước khi trang điểm khoảng 5 phút để lớp nền ăn mịn, không bị mốc.</p>
<h2>Lớp nền mỏng</h2>
<p>Thoa kem nền một lượng nhỏ bằng cọ ẩm, tán đều từ trong ra ngoài. Chấm thêm concealer ở vùng mắt nếu cần.</p>
<h2>Điểm nhấn</h2>
<p>Chải gọn lông mày, thoa son dưỡng có màu hoặc son lì tông đất. Hoàn thiện bằng một chút má hồng kem tạo hiệu ứng khỏe khoắn.</p>
HTML,
            ],
            [
                'title'   => 'Cấp ẩm đúng cách để da không bị bong tróc mùa hanh khô',
                'excerpt' => 'Ba lớp dưỡng ẩm đơn giản sẽ giúp da luôn ẩm mịn, không bị bong tróc khi thời tiết chuyển mùa.',
                'days'    => 12,
                'content' => <<<'HTML'
<p>Mùa hanh khô là lúc da dễ mất nước, trở nên khô ráp và bong tróc. Nguyên tắc là cấp ẩm từ trong ra ngoài.</p>
<h2>Uống đủ nước</h2>
<p>Thiếu nước từ bên trong khiến mọi loại kem dưỡng đều kém hiệu quả. Hãy uống 1.5 - 2 lít nước mỗi ngày.</p>
<h2>Ba lớp dưỡng ẩm</h2>
<ol>
<li>Toner cấp ẩm: thấm tỏi ướt da ngay sau khi rửa mặt.</li>
<li>Serum hyaluronic acid: thu hút nước vào sâu lớp biểu bì.</li>
<li>Kem dưỡng dạng đặc: khóa ẩm và phục hồi hàng rào bảo vệ da.</li>
</ol>
<p>Thực hiện đều đặn sẽ thấy da mềm mịn chỉ sau vài ngày.</p>
HTML,
            ],
            [
                'title'   => 'Reapply kem chống nắng đúng cách khi trang điểm',
                'excerpt' => 'Làm sao để thoa lại kem chống nắng giữa ngày mà không làm hỏng lớp trang điểm? Đây là bí quyết.',
                'days'    => 15,
                'content' => <<<'HTML'
<p>Kem chống nắng không thoa lại hiệu quả sẽ giảm dần, đặc biệt khi phải hoạt động ngoài trời nhiều.</p>
<h2>Chuẩn bị trước</h2>
<p>Chọn dạng phun sương hoặc phấn chống nắng tiện lợi. Trước khi thoa lại, dùng giấy thấm dầu nhẹ nhàng để bớt bóng.</p>
<h2>Thao tác</h2>
<p>Xịt hoặc thoa một lớp mỏng lên vùng da có trang điểm, dùng bông mút tán đều, tránh chà xát mạnh.</p>
<h2>Tần suất</h2>
<p>Thoa lại mỗi 3-4 tiếng nếu ở ngoài trời, hoặc ngay sau khi đi bơi, đổ nhiều mồ hôi.</p>
HTML,
            ],
        ];

        foreach ($blogs as $data) {
            $slug = Str::slug($data['title']);

            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id'      => $author->id,
                    'title'        => $data['title'],
                    'excerpt'      => $data['excerpt'],
                    'content'      => $data['content'],
                    'is_published' => true,
                    'published_at' => Carbon::now()->subDays($data['days']),
                ]
            );
        }

        $this->command?->info('Đã tạo ' . count($blogs) . ' bài viết blog mẫu.');
    }
}
