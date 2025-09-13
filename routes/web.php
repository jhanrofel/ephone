<?php

use App\Http\Controllers\CcBankRateController;
use App\Http\Controllers\CustomerDepositController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\TpRateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('application')->name('sales-order.')->group(function () {
        Route::get('/sales-order', [SalesOrderController::class, 'index'])->name('index');
        Route::post('/sales-order', [SalesOrderController::class, 'store'])->name('store');
        Route::patch('/sales-order', [SalesOrderController::class, 'update'])->name('update');
    });

    Route::prefix('application')->name('customer-deposit.')->group(function () {
        Route::get('/customer-deposit', [CustomerDepositController::class, 'index'])->name('index');
        Route::post('/customer-deposit', [CustomerDepositController::class, 'store'])->name('store');
        Route::patch('/customer-deposit', [CustomerDepositController::class, 'update'])->name('update');
    });

});

Route::get('/item/search-item', [ItemController::class, 'searchItemCode']);
Route::get('/sales-order/search', [SalesOrderController::class, 'searchSalesOrder']);
Route::get('/bank-rate/search', [CcBankRateController::class, 'search']);
Route::get('/tp-rate/search', [TpRateController::class, 'search']);
Route::get('/customer-deposit/search', [CustomerDepositController::class, 'search']);

require __DIR__.'/auth.php';
