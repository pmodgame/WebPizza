<?php

namespace Database\Factories;

use App\Models\car;
use App\Models\PMOD;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected $model = car::class;

    public function definition(): array
    {
        return [
            'make' => fake()->word(),
            'model' => fake()->word(),
            'produced_on' => fake()->date(),
            'mf_id' => PMOD::factory(),
        ];
    }
}