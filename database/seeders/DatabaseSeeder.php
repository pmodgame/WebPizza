<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\car;
use App\Models\PMOD;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call food seeder for the store
        $this->call(FoodSeeder::class);

        // tạo 10 hãng cố định
        $manufacturers = collect(range(0, 9))->map(function ($i) {
            return PMOD::factory()->fixedBrand($i)->create();
        });

        // mỗi hãng 2 xe
        $manufacturers->each(function ($mf) {
            car::factory()->count(2)->create([
                'mf_id' => $mf->id,
                'make' => $mf->mf_name,
            ]);
        });
    }
}