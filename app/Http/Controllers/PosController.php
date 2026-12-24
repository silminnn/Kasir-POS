<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Product::where('status', 'active')
            ->distinct()
            ->pluck('category');

        $query = Product::where('status', 'active');

        if ($request->has('category') && $request->category !== 'all' && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->get();

        return view('pos.index', compact('products', 'categories'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|gt:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,qris,transfer',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $totalAmount = 0;
            $itemsToProcess = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                $qty = (float) $item['quantity'];

                if ((float) $product->stock < $qty) {
                    $formattedStock = $product->formatted_stock;
                    return response()->json([
                        'success' => false,
                        'message' => "Stok untuk {$product->name} tidak mencukupi (Tersisa: {$formattedStock} {$product->unit}).",
                    ], 422);
                }

                $subtotal = round($product->selling_price * $qty, 2);
                $totalAmount += $subtotal;

                $itemsToProcess[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            if ($request->paid_amount < $totalAmount) {
                return response()->json([
                    'success' => false,
                    'message' => "Jumlah pembayaran kurang dari total tagihan (Total: Rp " . number_format($totalAmount, 0, ',', '.') . ").",
                ], 422);
            }

            $changeAmount = $request->paid_amount - $totalAmount;
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $changeAmount,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'status' => 'success',
            ]);

            foreach ($itemsToProcess as $processed) {
                $product = $processed['product'];
                $qty = $processed['quantity'];

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'cost_price' => $product->cost_price,
                    'selling_price' => $product->selling_price,
                    'quantity' => $qty,
                    'subtotal' => $processed['subtotal'],
                ]);

                // Decrement Stock
                $product->stock = max(0, (float) $product->stock - $qty);
                $product->save();

                // Record Stock Movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'sale',
                    'quantity' => -$qty,
                    'notes' => "Penjualan invoice: {$invoiceNumber}",
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'invoice_number' => $transaction->invoice_number,
                'redirect_url' => route('pos.receipt', $transaction->id),
            ]);
        });
    }


    public function receipt($id)
    {
        $transaction = Transaction::with(['user', 'details'])->findOrFail($id);
        return view('pos.receipt', compact('transaction'));
    }
}
