<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $catBakso = Category::where('name', 'Bakso Ikan')->first();
        $catMinuman = Category::where('name', 'Minuman')->first();
        $catCemilan = Category::where('name', 'Cemilan')->first();

        $products = [
            [
                'code' => 'P001',
                'name' => 'Bakso Ikan Halus (Porsi)',
                'category_id' => $catBakso?->id,
                'category' => 'Bakso Ikan',
                'cost_price' => 8000,
                'selling_price' => 12000,
                'stock' => 50,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'code' => 'P002',
                'name' => 'Bakso Ikan Urat (Porsi)',
                'category_id' => $catBakso?->id,
                'category' => 'Bakso Ikan',
                'cost_price' => 10000,
                'selling_price' => 15000,
                'stock' => 45,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'code' => 'P003',
                'name' => 'Bakso Ikan Telur',
                'category_id' => $catBakso?->id,
                'category' => 'Bakso Ikan',
                'cost_price' => 12000,
                'selling_price' => 18000,
                'stock' => 30,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'code' => 'P004',
                'name' => 'Bakso Ikan Super Pedas',
                'category_id' => $catBakso?->id,
                'category' => 'Bakso Ikan',
                'cost_price' => 11000,
                'selling_price' => 16000,
                'stock' => 25,
                'unit' => 'porsi',
                'status' => 'active',
            ],
            [
                'code' => 'P005',
                'name' => 'Es Teh Manis',
                'category_id' => $catMinuman?->id,
                'category' => 'Minuman',
                'cost_price' => 1500,
                'selling_price' => 4000,
                'stock' => 100,
                'unit' => 'gelas',
                'status' => 'active',
            ],
            [
                'code' => 'P006',
                'name' => 'Es Jeruk Segar',
                'category_id' => $catMinuman?->id,
                'category' => 'Minuman',
                'cost_price' => 2500,
                'selling_price' => 6000,
                'stock' => 80,
                'unit' => 'gelas',
                'status' => 'active',
            ],
            [
                'code' => 'P007',
                'name' => 'Kerupuk Ikan Gurih',
                'category_id' => $catCemilan?->id,
                'category' => 'Cemilan',
                'cost_price' => 1000,
                'selling_price' => 2500,
                'stock' => 60,
                'unit' => 'bungkus',
                'status' => 'active',
            ],
        ];

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['code' => $item['code']],
                $item
            );

            StockMovement::updateOrCreate(
                ['product_id' => $product->id, 'type' => 'in', 'notes' => 'Stok awal produk'],
                [
                    'user_id' => $admin?->id,
                    'quantity' => $product->stock,
                ]
            );
        }
    }
}
