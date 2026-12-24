<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Password Admin (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return auth()->user()->isKasir()
            ? redirect()->route('pos.index')
            : redirect()->route('dashboard');
    });

    // Dashboard (Admin & Kasir)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kasir / POS Module (Admin & Kasir)
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');

    // Riwayat Transaksi (Admin & Kasir)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');

    // Admin Only Routes
    Route::middleware([CheckRole::class . ':admin'])->group(function () {
        // Kategori Produk
        Route::resource('categories', CategoryController::class);

        // Produk
        Route::resource('products', ProductController::class);

        // Stok
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/in', [StockController::class, 'stockInView'])->name('stock.in');
        Route::post('/stock/in', [StockController::class, 'storeStockIn']);
        Route::get('/stock/out', [StockController::class, 'stockOutView'])->name('stock.out');
        Route::post('/stock/out', [StockController::class, 'storeStockOut']);

        // Pengeluaran
        Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'destroy']);

        // Laporan
        Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('/reports/financial', [ReportController::class, 'financialReport'])->name('reports.financial');

        // Cancel Transaction
        Route::post('/transactions/{id}/cancel', [TransactionController::class, 'cancel'])->name('transactions.cancel');

        // Manajemen Pengguna (Admin Only)
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });
});
