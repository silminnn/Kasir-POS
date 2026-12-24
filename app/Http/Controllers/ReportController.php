<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $query = Transaction::where('status', 'success')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        $totalRevenue = (clone $query)->sum('total_amount');
        $totalTransactions = (clone $query)->count();

        $itemSales = TransactionDetail::whereHas('transaction', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'success')
              ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        })
        ->select('product_name', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(subtotal) as total_sales'))
        ->groupBy('product_name')
        ->orderByDesc('total_sales')
        ->get();

        $dailySales = Transaction::where('status', 'success')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(id) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'itemSales',
            'dailySales'
        ));
    }

    public function financialReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Gross Revenue
        $totalRevenue = Transaction::where('status', 'success')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->sum('total_amount');

        // HPP / Cost of Goods Sold
        $cogs = TransactionDetail::whereHas('transaction', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'success')
              ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        })->sum(DB::raw('cost_price * quantity'));

        $grossProfit = $totalRevenue - $cogs;

        // Total Expenses
        $totalExpenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');

        // Net Profit
        $netProfit = $grossProfit - $totalExpenses;

        $expenseCategories = Expense::whereBetween('date', [$startDate, $endDate])
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        return view('reports.financial', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'cogs',
            'grossProfit',
            'totalExpenses',
            'netProfit',
            'expenseCategories'
        ));
    }
}
