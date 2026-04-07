<?php

namespace Database\Factories;

use App\Models\PMOD;
use Illuminate\Database\Eloquent\Factories\Factory;

class PMODFactory extends Factory
{
    protected $model = PMOD::class;

    public function definition(): array
    {
        return [
            'mf_name' => fake()->company(),
        ];
    }

    // 10 hãng cố định
    public function fixedBrand($index)
    {
        $brands = [
            'Toyota',
            'Honda',
            'Ford',
            'BMW',
            'Mercedes-Benz',
            'Audi',
            'Hyundai',
            'Kia',
            'Mazda',
            'Nissan',
        ];

        return $this->state([
            'mf_name' => $brands[$index],
        ]);
    }
}