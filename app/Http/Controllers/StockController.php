<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::orderBy('name')->get();

        $query = StockMovement::with(['product', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('stock.index', compact('products', 'movements'));
    }

    public function stockInView()
    {
        $products = Product::where('status', 'active')->orderBy('name')->get();
        return view('stock.in', compact('products'));
    }

    public function storeStockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);
            $qty = (float) $request->quantity;
            $product->stock = (float) $product->stock + $qty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $qty,
                'notes' => $request->notes ?? 'Penerimaan stok masuk',
            ]);
        });

        return redirect()->route('stock.index')->with('success', 'Stok masuk berhasil dicatat!');
    }

    public function stockOutView()
    {
        $products = Product::where('status', 'active')->orderBy('name')->get();
        return view('stock.out', compact('products'));
    }

    public function storeStockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = (float) $request->quantity;

        if ((float) $product->stock < $qty) {
            return back()->withErrors(['quantity' => "Stok {$product->name} tidak mencukupi (Tersisa: {$product->formatted_stock} {$product->unit})."])->withInput();
        }

        DB::transaction(function () use ($request, $product, $qty) {
            $product->stock = max(0, (float) $product->stock - $qty);
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => -$qty,
                'notes' => $request->notes ?? 'Pengurangan / kerusakan stok keluar',
            ]);
        });

        return redirect()->route('stock.index')->with('success', 'Stok keluar berhasil dicatat!');
    }
}
