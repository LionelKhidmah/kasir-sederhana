<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('products', ProductController::class)->except(['show', 'create']);
Route::get('/kasir', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('/kasir', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/struk/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
Route::get('/laporan', [ReportController::class, 'daily'])->name('reports.daily');
