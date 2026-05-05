<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\App\Models\ShopPolicy::truncate();

\App\Models\ShopPolicy::create([
    'title' => 'Giao hàng miễn phí',
    'content' => '<p>Pizza Express giao hàng miễn phí trong phạm vi 4km từ cửa hàng gần nhất. Phí giao hàng có thể thay đổi trong một số trường hợp thời tiết khắc nghiệt.</p>'
]);

\App\Models\ShopPolicy::create([
    'title' => 'Thời gian làm việc',
    'content' => '<p>Tổng đài Pizza Express tiếp nhận đơn hàng trong khung giờ từ 8:00 – 21:00 hàng ngày. Bộ phận giao hàng của chúng tôi có thể phục vụ Quý khách ngoài khung giờ trên nếu có yêu cầu.</p>'
]);

\App\Models\ShopPolicy::create([
    'title' => 'Giao nhận sản phẩm',
    'content' => '<p>Quý khách vui lòng kiểm tra và đối chiếu sản phẩm với hóa đơn trước khi thanh toán với nhân viên giao hàng của chúng tôi. Sau khi giao hàng thành công, Pizza Express sẽ không chịu trách nhiệm đối với hình thức và số lượng sản phẩm đã bàn giao.</p>'
]);

\App\Models\ShopPolicy::create([
    'title' => 'Bảo mật thông tin',
    'content' => '<p>Pizza Express tôn trọng và cam kết bảo mật các thông tin mang tính riêng tư của Quý khách. Chúng tôi sẽ chỉ sử dụng thông tin Quý khách cung cấp cho mục đích cung cấp dịch vụ và chăm sóc khách hàng.</p>'
]);

echo "Seeded policies.\n";
