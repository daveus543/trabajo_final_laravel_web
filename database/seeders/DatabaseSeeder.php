<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Marcas
        DB::table('brands')->insert([
            ['id' => 1, 'name' => 'Dior', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Chanel', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Yves Saint Laurent', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Carolina Herrera', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Categorías olfativas
        DB::table('olfactory_categories')->insert([
            ['id' => 1, 'name' => 'Amaderado', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Cítrico', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Aromático', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Oriental', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Perfumes
        $this->call([
            PerfumeSeeder::class,
        ]);
    }
}