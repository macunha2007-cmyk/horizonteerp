<?php

use App\Http\Controllers\SaleReceiptController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

/*
|--------------------------------------------------------------------------
| PDF Comprovante de Venda
|--------------------------------------------------------------------------
*/

Route::get(
    '/sales/{sale}/receipt',
    [SaleReceiptController::class, 'print']
)->name('sales.receipt');

require __DIR__.'/auth.php';