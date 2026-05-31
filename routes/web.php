<?php

use App\Http\Controllers\SaleReceiptController;
use App\Http\Controllers\CashRegisterReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get(
    '/sales/{sale}/receipt',
    [SaleReceiptController::class, 'print']
)->name('sales.receipt');

Route::get(
    '/cash-registers/{cashRegister}/report',
    [CashRegisterReportController::class, 'print']
)->name('cash-registers.report');

require __DIR__.'/auth.php';