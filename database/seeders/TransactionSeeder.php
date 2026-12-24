<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?? User::first();
        $p1 = Product::where('code', 'P001')->first();
        $p2 = Product::where('code', 'P002')->first();
        $p5 = Product::where('code', 'P005')->first();

        if ($p1 && $p2 && $p5 && $kasir) {
            $inv1 = 'INV-' . date('Ymd') . '-001';
            $t1 = Transaction::updateOrCreate(
                ['invoice_number' => $inv1],
                [
                    'user_id' => $kasir->id,
                    'total_amount' => 31000,
                    'paid_amount' => 50000,
                    'change_amount' => 19000,
                    'payment_method' => 'cash',
                    'notes' => 'Makan di tempat',
                    'status' => 'success',
                    'created_at' => now()->subHours(3),
                ]
            );

            TransactionDetail::updateOrCreate(
                ['transaction_id' => $t1->id, 'product_id' => $p1->id],
                [
                    'product_name' => $p1->name,
                    'cost_price' => $p1->cost_price,
                    'selling_price' => $p1->selling_price,
                    'quantity' => 2,
                    'subtotal' => 24000,
                ]
            );

            TransactionDetail::updateOrCreate(
                ['transaction_id' => $t1->id, 'product_id' => $p5->id],
                [
                    'product_name' => $p5->name,
                    'cost_price' => $p5->cost_price,
                    'selling_price' => $p5->selling_price,
                    'quantity' => 1,
                    'subtotal' => 4000,
                ]
            );

            $inv2 = 'INV-' . date('Ymd') . '-002';
            $t2 = Transaction::updateOrCreate(
                ['invoice_number' => $inv2],
                [
                    'user_id' => $kasir->id,
                    'total_amount' => 21000,
                    'paid_amount' => 21000,
                    'change_amount' => 0,
                    'payment_method' => 'qris',
                    'notes' => 'Bungkus',
                    'status' => 'success',
                    'created_at' => now()->subHours(1),
                ]
            );

            TransactionDetail::updateOrCreate(
                ['transaction_id' => $t2->id, 'product_id' => $p2->id],
                [
                    'product_name' => $p2->name,
                    'cost_price' => $p2->cost_price,
                    'selling_price' => $p2->selling_price,
                    'quantity' => 1,
                    'subtotal' => 15000,
                ]
            );
        }
    }
}
