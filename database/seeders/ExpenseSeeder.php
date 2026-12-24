<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $expenses = [
            [
                'title' => 'Pembelian Bumbu Dapur & Rempah',
                'amount' => 150000,
                'category' => 'Bahan Baku',
                'date' => now()->format('Y-m-d'),
                'notes' => 'Pembelian bawang, cabai, dan bumbu halus pasar',
            ],
            [
                'title' => 'Pembelian Plastik Kemasan & Struk',
                'amount' => 75000,
                'category' => 'Operasional',
                'date' => now()->subDay()->format('Y-m-d'),
                'notes' => 'Kertas thermal & mangkok plastik take away',
            ],
            [
                'title' => 'Biaya Kebersihan & Listrik Harian',
                'amount' => 50000,
                'category' => 'Utilitas',
                'date' => now()->subDays(2)->format('Y-m-d'),
                'notes' => 'Token listrik outlet & iuran sampah',
            ],
        ];

        foreach ($expenses as $item) {
            Expense::create(array_merge($item, ['user_id' => $admin?->id]));
        }
    }
}
