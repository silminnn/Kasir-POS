<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'details']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$request->start_date, $request->end_date]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['user', 'details.product'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    public function cancel($id)
    {
        $transaction = Transaction::with('details')->findOrFail($id);

        if ($transaction->status === 'cancelled') {
            return back()->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update(['status' => 'cancelled']);

            foreach ($transaction->details as $detail) {
                if ($detail->product_id && $detail->product) {
                    $prod = $detail->product;
                    $qty = (float) $detail->quantity;
                    $prod->stock = (float) $prod->stock + $qty;
                    $prod->save();

                    StockMovement::create([
                        'product_id' => $detail->product_id,
                        'user_id' => Auth::id(),
                        'type' => 'adjustment',
                        'quantity' => $qty,
                        'notes' => "Pembatalan transaksi invoice: {$transaction->invoice_number}",
                    ]);
                }
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
    }
}
