<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        // Catégories
        $metalCategory = Category::create([
            'name' => 'Métal',
            'slug' => 'metal',
            'description' => 'Découpe laser de métaux : inox, aluminium, acier',
            'is_active' => true,
            'sort_order' => 1
        ]);

        $woodCategory = Category::create([
            'name' => 'Bois',
            'slug' => 'bois',
            'description' => 'Découpe laser de bois : bois massif, MDF, contreplaqué',
            'is_active' => true,
            'sort_order' => 2
        ]);

        // Matériaux métal
        Material::create([
            'category_id' => $metalCategory->id,
            'name' => 'Inox 304L',
            'slug' => 'inox-304l',
            'description' => 'Acier inoxydable 304L, résistant à la corrosion',
            'thickness_options' => [1, 2, 3, 5],
            'base_price_per_m2' => 45.00,
            'cutting_price_per_meter' => 2.50,
            'min_thickness' => 1,
            'max_thickness' => 5,
            'density' => 7900,
            'properties' => ['resistant_corrosion' => true, 'food_grade' => true],
            'is_active' => true,
            'sort_order' => 1
        ]);

        Material::create([
            'category_id' => $metalCategory->id,
            'name' => 'Aluminium 5754',
            'slug' => 'aluminium-5754',
            'description' => 'Aluminium marine, léger et résistant',
            'thickness_options' => [2, 3, 5, 10],
            'base_price_per_m2' => 25.00,
            'cutting_price_per_meter' => 1.80,
            'min_thickness' => 2,
            'max_thickness' => 10,
            'density' => 2700,
            'properties' => ['lightweight' => true, 'marine_grade' => true],
            'is_active' => true,
            'sort_order' => 2
        ]);

        // Matériaux bois
        Material::create([
            'category_id' => $woodCategory->id,
            'name' => 'MDF',
            'slug' => 'mdf',
            'description' => 'Medium Density Fiberboard, surface lisse',
            'thickness_options' => [3, 5, 10, 15, 18],
            'base_price_per_m2' => 12.00,
            'cutting_price_per_meter' => 0.80,
            'min_thickness' => 3,
            'max_thickness' => 18,
            'density' => 750,
            'properties' => ['smooth_surface' => true, 'paintable' => true],
            'is_active' => true,
            'sort_order' => 1
        ]);
    }
}
