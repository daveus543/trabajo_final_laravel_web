<?php

namespace Database\Seeders;

use App\Models\Perfume;
use Illuminate\Database\Seeder;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        // --- PERFUMES DE DIOR (brand_id: 1) ---
    Perfume::create([
    'name' => 'Sauvage',
    'description' => 'Fragancia fresca y especiada con notas modernas y gran presencia.',
    'image' => 'https://fimgs.net/mdimg/perfume/375x500.25944.jpg',
    'brand_id' => 1,
    'olfactory_category_id' => 1,
]);

Perfume::create([
    'name' => 'Fahrenheit',
    'description' => 'Un clásico revolucionario con intensas notas de cuero, violeta y madera de cedro.',
    'image' => 'https://fimgs.net/mdimg/perfume/375x500.824.jpg',
    'brand_id' => 1,
    'olfactory_category_id' => 1,
]);

        Perfume::create([
            'name' => 'Dior Homme Intense',
            'description' => 'Fragancia sofisticada y sensual marcada por un acorde de iris elegante y maderas nobles.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.9034.jpg',
            'brand_id' => 1,
            'olfactory_category_id' => 3,
        ]);

        // --- PERFUMES DE CHANEL (brand_id: 2) ---
        Perfume::create([
            'name' => 'Bleu de Chanel',
            'description' => 'Perfume elegante y sofisticado con fondo amaderado refinado.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.8577.jpg',
            'brand_id' => 2,
            'olfactory_category_id' => 2,
        ]);

        Perfume::create([
            'name' => 'Allure Homme Sport',
            'description' => 'Aroma fresco, vivaz y chispeante mezclado con notas cristalinas y toques amaderados.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.1345.jpg',
            'brand_id' => 2,
            'olfactory_category_id' => 2,
        ]);

        Perfume::create([
            'name' => 'Egoiste Platinum',
            'description' => 'Una fragancia brillante y masculina con notas verdes, lavanda y un fondo exótico muy distinguido.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.889.jpg',
            'brand_id' => 2,
            'olfactory_category_id' => 3,
        ]);

        // --- PERFUMES DE YVES SAINT LAURENT (brand_id: 3) ---
        Perfume::create([
            'name' => 'Y EDP',
            'description' => 'Aroma moderno con notas frescas y dulces pensado para uso diario.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.44120.jpg',
            'brand_id' => 3,
            'olfactory_category_id' => 3,
        ]);

        Perfume::create([
            'name' => 'La Nuit de L\'Homme',
            'description' => 'Un perfume nocturno y seductor con una carga intensa de cardamomo, cedro y cumarina.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.6521.jpg',
            'brand_id' => 3,
            'olfactory_category_id' => 1,
        ]);

        Perfume::create([
            'name' => 'Kouros',
            'description' => 'Una fragancia potente, clásica y robusta con marcados acordes de musgo y especias.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.380.jpg',
            'brand_id' => 3,
            'olfactory_category_id' => 2,
        ]);

        // --- PERFUMES DE CAROLINA HERRERA (brand_id: 4) ---
        Perfume::create([
            'name' => 'Good Girl',
            'description' => 'Una fragancia femenina y audaz con notas de jazmín, cacao y tonka.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.36737.jpg',
            'brand_id' => 4,
            'olfactory_category_id' => 4,
        ]);

        Perfume::create([
            'name' => '212 VIP',
            'description' => 'Fragancia exclusiva y sofisticada con notas de gardenia, musk y madera.',
            'image' => 'https://fimgs.net/mdimg/perfume/375x500.11399.jpg',
            'brand_id' => 4,
            'olfactory_category_id' => 4,
        ]);
    }
}