<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bakso Ikan',
                'description' => 'Aneka varian bakso ikan olahan khas Sinar Bahari',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Minuman segar pelengkap hidangan',
            ],
            [
                'name' => 'Cemilan',
                'description' => 'Kerupuk, kripik, dan cemilan pelengkap',
            ],
            [
                'name' => 'Paket Combo',
                'description' => 'Paket hemat kombinasi makan & minum',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                [
                    'slug' => Str::slug($cat['name']),
                    'description' => $cat['description'],
                ]
            );
        }
    }
}
