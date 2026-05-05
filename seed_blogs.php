<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Post;

Post::truncate();

Post::create([
    'title' => 'Món Ăn Đường Phố Trapizzino: “Sandwich nóng” ở Italy',
    'slug' => 'mon-an-duong-pho-trapizzino-sandwich-nong-o-italy',
    'summary' => 'Sự hấp dẫn đến từ những món ăn “đường phố” luôn khiến các thực khách không thể chối từ. Trapizzino, một loại sandwich riêng pha trộn với phong cách bánh pizza...',
    'content' => '<p>Trapizzino, một loại sandwich riêng pha trộn với phong cách bánh pizza. Các cẩm nang du lịch coi là một trong những món ăn đường phố nhất thiết du khách phải nếm khi đến Italy.</p>
<p>Loại bánh này có vỏ bánh giòn tan, ruột mềm mại, ăn cùng các loại thịt, rau củ quả hầm nhừ và phô mai bào Parmigiano nổi tiếng của miền Trung Italy.</p>
<p>Trapizzino hiện đã được đăng ký sở hữu bản quyền về nhãn hiệu và thu được nhiều thành công ở các thành phố lớn trên thế giới.</p>',
    'image' => 'blog1.png',
    'type' => 'blog',
    'is_active' => 1
]);

Post::create([
    'title' => 'Lý Do Khiến Công Việc Của Người Thợ Làm Bánh Pizza Luôn Bền Vững',
    'slug' => 'ly-do-khien-cong-viec-cua-nguoi-tho-lam-banh-pizza-luon-ben-vung',
    'summary' => 'Nước Ý được biết đến nhiều với phong cảnh nên thơ và nền văn hoá ẩm thực tuyệt vời. Pizza là một trong số đó...',
    'content' => '<p>Thế nào là một chiếc bánh Pizza ngon? Điều này đòi hỏi người thợ làm bánh cần kết hợp hài hoà giữa phần nhân và đế bánh. Pizza nổi tiếng trên toàn thế giới với sự đa dạng về phần nhân.</p>
<p>Một phần nào đó, điều này phụ thuộc nhiều vào sở thích mỗi người với cách lựa chọn loại đế dày hay mỏng. Đế bánh với lớp ngoài giòn rụm, cùng với phần nhân bên trong thật mềm và xốp, không chỉ vậy bột bánh phải được nặn thật kỹ sao cho vừa mịn vừa nhuyễn.</p>
<p>Có một vài công thức làm đế bánh cần phải chuẩn bị lên men từ 1 – 2 ngày. Nghề làm bánh pizza luôn đòi hỏi sự tận tâm và kiên nhẫn, đó là lý do công việc này luôn bền vững.</p>',
    'image' => 'blog2.png',
    'type' => 'blog',
    'is_active' => 1
]);

Post::create([
    'title' => 'Pizza mua 1 tặng 1 xuyên tuần',
    'slug' => 'pizza-mua-1-tang-1',
    'summary' => 'Pizza mua 1 tặng 1 thứ 2, thứ 3, thứ 4, thứ 5, thứ 6, thứ 7, chủ nhật, khuyến mãi chỉ có tại đây. 2 bánh pizza chỉ với giá cực sốc.',
    'content' => '<p>Chương trình khuyến mãi lớn nhất trong năm: Mua 1 tặng 1 cả tuần.</p>
<ul>
<li>Thứ 2, thứ 3, thứ 4: Mua 2 pizza cỡ lớn chỉ với 180.000đ</li>
<li>Thứ 5, thứ 6: Mua 2 pizza cỡ lớn chỉ với 200.000đ</li>
<li>Thứ 7, chủ nhật: Mua 2 pizza cỡ lớn chỉ với 220.000đ</li>
</ul>
<p>Miễn phí vận chuyển trong vòng 4km. Để biết thêm chi tiết vui lòng liên hệ tổng đài đặt bánh.</p>',
    'image' => 'blog3.png',
    'type' => 'blog',
    'is_active' => 1
]);

Post::create([
    'title' => 'Đặt Bánh Pizza Online Nhanh Chóng Tiện Lợi',
    'slug' => 'dat-banh-pizza-online',
    'summary' => 'Ăn pizza tại đâu phù hợp là câu hỏi nhận được sự tìm kiếm của mọi người. Hãy thử dịch vụ đặt hàng online tiện lợi của chúng tôi.',
    'content' => '<p>Pizza luôn được kiểm chứng là món ăn ngon cùng giá trị dinh dưỡng cao và rất tốt với sức khoẻ. Có nhiều thực khách yêu thích món này đơn giản nó tiện lợi và đa dạng vì giá phải chăng.</p>
<p>Đến với hệ thống đặt hàng online, chúng tôi mang đến dịch vụ đưa hàng pizza nhanh chóng tận nơi – đây là điểm cộng lớn đã thu hút rất nhiều khách hàng.</p>
<p>Chỉ cần vài thao tác trên điện thoại, bánh nóng hổi sẽ được giao tận nhà trong chưa đầy 30 phút!</p>',
    'image' => 'blog4.png',
    'type' => 'blog',
    'is_active' => 1
]);

echo "Seeded 4 posts.\n";
