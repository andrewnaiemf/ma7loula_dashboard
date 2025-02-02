<?php

use Illuminate\Support\Facades\Route;
use Modules\Products\App\Http\Controllers\ProductsController;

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
    Route::resource('products', ProductsController::class)->names('products');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/product-categories', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'index'])->name('product-categories.index');
    Route::get('admin/product-categories/api', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'api'])->name('product-categories.api');
    Route::get('admin/product-categories/create', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'create'])->name('product-categories.create');
    Route::post('admin/product-categories', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'store'])->name('product-categories.store');
    Route::get('admin/product-categories/{model}', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'show'])->name('product-categories.show');
    Route::get('admin/product-categories/{model}/edit', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'edit'])->name('product-categories.edit');
    Route::post('admin/product-categories/{model}', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'update'])->name('product-categories.update');
    Route::delete('admin/product-categories/{model}', [\Modules\Products\App\Http\Controllers\ProductCategoryController::class, 'destroy'])->name('product-categories.destroy');
});
