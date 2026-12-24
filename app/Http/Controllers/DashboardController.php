<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->format('Y-m-d');

        // Today's Sales
        $todaySales = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->sum('total_amount');

        $todayTransactionsCount = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->count();

        // Today's Expenses
        $todayExpenses = Expense::whereDate('date', $today)->sum('amount');

        // Total Products & Low Stock Alert
        $totalProducts = Product::where('status', 'active')->count();
        $lowStockProducts = Product::where('status', 'active')
            ->where('stock', '<=', 10)
            ->get();

        // Recent Transactions
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Top Selling Products
        $topProducts = TransactionDetail::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Sales Chart Data (Last 7 Days)
        $chartDates = [];
        $chartSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartDates[] = date('d M', strtotime($date));
            $chartSales[] = Transaction::whereDate('created_at', $date)
                ->where('status', 'success')
                ->sum('total_amount');
        }

        return view('dashboard', compact(
            'todaySales',
            'todayTransactionsCount',
            'todayExpenses',
            'totalProducts',
            'lowStockProducts',
            'recentTransactions',
            'topProducts',
            'chartDates',
            'chartSales'
        ));
    }
}
