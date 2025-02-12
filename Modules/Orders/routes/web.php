<?php

use Illuminate\Support\Facades\Route;
use Modules\Orders\App\Http\Controllers\OrdersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([], function () {
    Route::resource('orders', OrdersController::class)->names('orders');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/orders', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('admin/orders/api', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'api'])->name('orders.api');
    Route::get('admin/orders/create', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'create'])->name('orders.create');
    Route::post('admin/orders', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
    Route::get('admin/orders/{model}', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::get('admin/orders/{model}/edit', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'edit'])->name('orders.edit');
    Route::post('admin/orders/{model}', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'update'])->name('orders.update');
    Route::delete('admin/orders/{model}', [\Modules\Orders\App\Http\Controllers\OrderController::class, 'destroy'])->name('orders.destroy');
});
