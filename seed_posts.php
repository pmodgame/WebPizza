<?php

use App\Models\Post;
use Illuminate\Support\Str;

$posts = [
    [
        'title' => 'Chính sách bảo mật',
        'type' => 'policy',
        'summary' => 'Chính sách bảo mật thông tin khách hàng của Pizza Express.',
        'content' => '<h2>1. Mục đích và phạm vi thu thập</h2>
<p>Việc thu thập dữ liệu chủ yếu trên website bao gồm: email, điện thoại, tên đăng nhập, mật khẩu đăng nhập, địa chỉ khách hàng. Đây là các thông tin mà Pizza Express cần khách hàng cung cấp bắt buộc khi đăng ký sử dụng dịch vụ và để Pizza Express liên hệ xác nhận khi khách hàng đăng ký sử dụng dịch vụ trên website nhằm đảm bảo quyền lợi cho cho người tiêu dùng.</p>
<h2>2. Phạm vi sử dụng thông tin</h2>
<p>Website sử dụng thông tin thành viên cung cấp để:</p>
<ul>
<li>Cung cấp các dịch vụ đến khách hàng.</li>
<li>Gửi các thông báo về các hoạt động trao đổi thông tin giữa khách hàng và Pizza Express.</li>
<li>Ngừa các hoạt động phá hủy tài khoản người dùng của khách hàng hoặc các hoạt động giả mạo khách hàng.</li>
<li>Liên lạc và giải quyết với khách hàng trong những trường hợp đặc biệt.</li>
</ul>
<h2>3. Thời gian lưu trữ thông tin</h2>
<p>Dữ liệu cá nhân của khách hàng sẽ được lưu trữ cho đến khi có yêu cầu hủy bỏ hoặc tự khách hàng đăng nhập và thực hiện hủy bỏ. Còn lại trong mọi trường hợp thông tin cá nhân khách hàng sẽ được bảo mật trên máy chủ của Pizza Express.</p>',
    ],
    [
        'title' => 'Khuyến mãi Thứ 3 Mua 1 Tặng 1',
        'type' => 'blog',
        'summary' => 'Chương trình khuyến mãi siêu hot vào mỗi thứ 3 hàng tuần.',
        'content' => '<p>Thứ 3 hàng tuần, Pizza Express mang đến cho bạn chương trình siêu ưu đãi Mua 1 Tặng 1 áp dụng cho mọi loại Pizza size L và M.</p>
<p>Đừng bỏ lỡ cơ hội thưởng thức những chiếc Pizza giòn rụm, nóng hổi, ngập tràn phô mai cùng bạn bè và gia đình.</p>
<p>Điều kiện áp dụng:</p>
<ul>
<li>Áp dụng khi mua mang về hoặc giao hàng tận nơi.</li>
<li>Không áp dụng chung với các chương trình khuyến mãi khác.</li>
<li>Pizza tặng có giá trị bằng hoặc thấp hơn Pizza mua.</li>
</ul>',
    ],
    [
        'title' => 'Khai trương chi nhánh mới tại Quận 1',
        'type' => 'blog',
        'summary' => 'Sự kiện khai trương chi nhánh Pizza Express mới với nhiều ưu đãi.',
        'content' => '<p>Chào mừng bạn đến với chi nhánh mới nhất của Pizza Express tại trung tâm Quận 1!</p>
<p>Với không gian hiện đại, ấm cúng và thực đơn đa dạng, chúng tôi hy vọng sẽ mang đến cho bạn những trải nghiệm ẩm thực tuyệt vời nhất.</p>
<p>Nhân dịp khai trương, giảm ngay 20% tổng hóa đơn cho 100 khách hàng đầu tiên!</p>',
    ]
];

foreach ($posts as $data) {
    $post = new Post();
    $post->title = $data['title'];
    $post->slug = Str::slug($data['title']) . '-' . time() . rand(1, 100);
    $post->type = $data['type'];
    $post->summary = $data['summary'];
    $post->content = $data['content'];
    $post->is_active = 1;
    $post->save();
}

echo "Seeded posts.";
