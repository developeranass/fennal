<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/', 'orders');
    Route::apiResource('orders', OrderController::class)->except('show');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/orders/{order}/invoice', fn (\App\Models\Order $order) => view('invoice', compact('order')));

    /* Inventory */
    Route::view('/inventory', 'inventory');
    Route::apiResource('stocks', \App\Http\Controllers\StockController::class)->except('show');
    Route::post('/stocks/{stock}/adjust', [\App\Http\Controllers\StockController::class, 'adjust']);


});