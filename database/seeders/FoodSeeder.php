<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fruits = [
            ['name' => 'Táo Đỏ Hữu Cơ Mỹ', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/1/15/Red_Apple.jpg', 'price' => 120000, 'old_price' => 150000, 'category' => 'Hoa quả', 'description' => 'Táo đỏ giòn ngọt, chứa nhiều vitamin C, táo chuẩn Mỹ nhập khẩu.'],
            ['name' => 'Chuối Nam Mỹ', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/8/8a/Banana-Single.jpg', 'price' => 45000, 'old_price' => null, 'category' => 'Hoa quả', 'description' => 'Chuối Nam Mỹ giàu potassium, dinh dưỡng tuyệt vời cho bữa sáng.'],
            ['name' => 'Cam Vàng Úc', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/c4/Orange-Fruit-Pieces.jpg', 'price' => 85000, 'old_price' => 110000, 'category' => 'Hoa quả', 'description' => 'Cam mọng nước, vỏ mỏng, ngọt thanh phù hợp làm sinh tố.'],
            ['name' => 'Dâu Tây Đà Lạt', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/1/11/Fresas.JPG', 'price' => 250000, 'old_price' => 280000, 'category' => 'Hoa quả', 'description' => 'Dâu xịn mọng nước, hàng bay trong ngày từ Đà Lạt.'],
            ['name' => 'Nho Mẫu Đơn Hàn Quốc', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/b/bb/Table_grapes_on_white.jpg', 'price' => 850000, 'old_price' => 999000, 'category' => 'Sản phẩm nổi bật', 'description' => 'Nho to tròn mọng nước không hạt siêu ngọt.'],
            ['name' => 'Dưa Hấu Không Hạt', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/4/40/Watermelons.jpg', 'price' => 35000, 'old_price' => null, 'category' => 'Hoa quả', 'description' => 'Dưa hấu Long An vỏ siêu mỏng.'],
            ['name' => 'Xoài Cát Hòa Lộc', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/9/90/Mango_-_single.jpg', 'price' => 120000, 'old_price' => 140000, 'category' => 'Hoa quả', 'description' => 'Tuyệt đỉnh xoài các từ vùng sông nước.'],
            ['name' => 'Bơ Booth Đắk Lắk', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/c9/Avocado_Hass_-_single_and_halved.jpg', 'price' => 95000, 'old_price' => 120000, 'category' => 'Sản phẩm nổi bật', 'description' => 'Bơ sáp béo ngậy cỡ lớn.'],
            ['name' => 'Dứa Mật Mộc Châu', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/cb/Pineapple_and_cross_section.jpg', 'price' => 45000, 'old_price' => 60000, 'category' => 'Hoa quả', 'description' => 'Dứa ngọt nhai luôn cả rễ, gọt vỏ sẵn.'],
            ['name' => 'Lựu Ai Cập', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Pomegranate_fruit.jpg', 'price' => 320000, 'old_price' => 350000, 'category' => 'Sản phẩm nổi bật', 'description' => 'Lựu to hạt mỏng ngập nước.'],
            ['name' => 'Đào Tiên Nhật Bản', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/9/9e/Autumn_Red_peaches.jpg', 'price' => 500000, 'old_price' => null, 'category' => 'Sản phẩm nổi bật', 'description' => 'Hàng xách tay cao cấp từ vùng Yamanashi.'],
            ['name' => 'Cherry Mỹ Size 9', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/f/f6/Cherry_crop.jpg', 'price' => 450000, 'old_price' => 500000, 'category' => 'Hoa quả', 'description' => 'Kích thước siêu khủng, cuống xanh mướt.'],
            ['name' => 'Kiwi Vàng New Zealand', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/b/b8/Kiwi_%28Actinidia_chinensis%29_1_Luc_Viatour.jpg', 'price' => 220000, 'old_price' => null, 'category' => 'Hoa quả', 'description' => 'Lượng Vitamin E phong phú tốt cho da.'],
            ['name' => 'Chanh Dây Tím', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/0/07/Passion_Fruit_-_whole_and_halved.jpg', 'price' => 60000, 'old_price' => null, 'category' => 'Rau hữu cơ', 'description' => 'Cực tốt khi pha làm nước giải khát thanh nhiệt.'],
            ['name' => 'Việt Quất Hữu Cơ', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/1/15/Blueberries.jpg', 'price' => 150000, 'old_price' => 180000, 'category' => 'Rau hữu cơ', 'description' => 'Việt quất bổ não sáng mắt tốt cho trẻ em.'],
            ['name' => 'Bưởi Da Xanh Bến Tre', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/d/dd/Pomelo_fruit.jpg', 'price' => 85000, 'old_price' => null, 'category' => 'Hoa quả', 'description' => 'Tép giòn rụm không he đắng.'],
            ['name' => 'Lê Nam Phi', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/cf/Pears.jpg', 'price' => 160000, 'old_price' => 180000, 'category' => 'Sản phẩm nổi bật', 'description' => 'Ngọt rụm mềm tan.'],
            ['name' => 'Thanh Long Ruột Đỏ', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/4/48/Pitaya_cross_section_ed2.jpg', 'price' => 40000, 'old_price' => null, 'category' => 'Hoa quả', 'description' => 'Giàu dưỡng chất tăng đề kháng.'],
            ['name' => 'Măng Cụt Thái', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/3/36/Mangosteen.jpg', 'price' => 95000, 'old_price' => 120000, 'category' => 'Hoa quả', 'description' => 'Ngọt lim dẻo thịt.'],
            ['name' => 'Mâm Xôi Đen', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/8/80/Blackberries_%28Rubus_fruticosus%29.jpg', 'price' => 280000, 'old_price' => null, 'category' => 'Rau hữu cơ', 'description' => 'Tinh hoa quý từ mẹ thiên nhiên.']
        ];
        
        \App\Models\Food::insert($fruits);
    }
}
