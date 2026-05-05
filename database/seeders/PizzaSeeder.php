<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TypeProduct;
use App\Models\Product;

class PizzaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Xóa dữ liệu cũ (đã truncate ở bước trước, nhưng để chắc chắn có thể truncate ở đây nếu cần, nhưng thôi)
        
        // 1. Tạo các danh mục
        $categories = [
            ['name' => 'Pizza', 'description' => 'Pizza ngon tuyệt đỉnh', 'image' => 'pizza_cat.jpg'],
            ['name' => 'Sườn BBQ', 'description' => 'Sườn nướng BBQ thơm lừng', 'image' => 'suon_cat.jpg'],
            ['name' => 'Mì Ý', 'description' => 'Mì Ý chuẩn vị', 'image' => 'mi_cat.jpg'],
            ['name' => 'Salad', 'description' => 'Salad tươi ngon', 'image' => 'salad_cat.jpg'],
            ['name' => 'Đồ Uống', 'description' => 'Nước giải khát các loại', 'image' => 'drink_cat.jpg'],
            ['name' => 'Pizza Cấp Đông', 'description' => 'Pizza đông lạnh', 'image' => 'frozen_cat.jpg'],
            ['name' => 'Combo', 'description' => 'Combo siêu tiết kiệm', 'image' => 'combo_cat.jpg'],
            ['name' => 'Khác', 'description' => 'Các món ăn kèm khác', 'image' => 'other_cat.jpg'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $type = TypeProduct::create([
                'name' => $cat['name'],
                'description' => $cat['description'],
                'image' => $cat['image']
            ]);
            $categoryIds[$cat['name']] = $type->id;
        }

        $jsonFile = __DIR__ . '/../../scraped_products.json';
        if (file_exists($jsonFile)) {
            $pizzas = json_decode(file_get_contents($jsonFile), true);
            foreach ($pizzas as $item) {
                $catName = isset($item['cat']) ? $item['cat'] : 'Pizza';
                if (!isset($categoryIds[$catName])) {
                    continue;
                }
                
                // Add descriptions based on category or keep empty if none
                $description = $item['description'];
                if (empty($description)) {
                    if ($catName == 'Pizza') $description = 'Pizza nướng lò củi thơm ngon.';
                    elseif ($catName == 'Sườn BBQ') $description = 'Sườn nướng sốt BBQ đậm đà.';
                    elseif ($catName == 'Mì Ý') $description = 'Mì Ý chuẩn vị truyền thống.';
                    elseif ($catName == 'Salad') $description = 'Salad rau củ tươi mát.';
                    elseif ($catName == 'Đồ Uống') $description = 'Nước giải khát mát lạnh.';
                    else $description = 'Món ăn kèm hấp dẫn.';
                }

                Product::create([
                    'name' => $item['name'],
                    'id_type' => $categoryIds[$catName],
                    'description' => $description,
                    'unit_price' => isset($item['unit_price']) ? $item['unit_price'] : $item['price'],
                    'promotion_price' => isset($item['promotion_price']) ? $item['promotion_price'] : 0,
                    'image' => $item['image'],
                    'unit' => 'Phần',
                    'new' => rand(0, 1)
                ]);
            }
        }
    }
}
