<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Brand;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Skincare',
            'Makeup',
            'Bodycare',
            'Haircare',
            'Fragrance',
            'Beauty Tools',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }

        $brands = [
            'SKINTIFIC',
            'SOMETHINC',
            'THE ORIGINOTE',
            'WARDAH',
            'EMINA',
            'SCARLETT',
            'MISE EN SCENE',
            'MAKE OVER',
            'MINISO',
            'ROSE ALL DAY',
            'AVOSKIN',
            'ESQA',
        ];

        foreach ($brands as $name) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}
