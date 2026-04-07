<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        $price = $this->faker->numberBetween(10, 100) * 1000;
        return [
            'name' => $this->faker->words(3, true),
            'image' => 'https://via.placeholder.com/300x300.png/00aa00?text=' . urlencode('food'),
            'price' => $price,
            'old_price' => $price + $this->faker->numberBetween(1, 20) * 1000,
            'category' => $this->faker->randomElement($categories),
            'description' => $this->faker->paragraph(3) . ' ' . $this->faker->sentence(10),
        ];
    }
}
