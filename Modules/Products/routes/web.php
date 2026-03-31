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

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/product-brands', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'index'])->name('product-brands.index');
    Route::get('admin/product-brands/api', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'api'])->name('product-brands.api');
    Route::get('admin/product-brands/create', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'create'])->name('product-brands.create');
    Route::post('admin/product-brands', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'store'])->name('product-brands.store');
    Route::get('admin/product-brands/{model}', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'show'])->name('product-brands.show');
    Route::get('admin/product-brands/{model}/edit', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'edit'])->name('product-brands.edit');
    Route::post('admin/product-brands/{model}', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'update'])->name('product-brands.update');
    Route::delete('admin/product-brands/{model}', [\Modules\Products\App\Http\Controllers\ProductBrandController::class, 'destroy'])->name('product-brands.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/products', [\Modules\Products\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    Route::get('admin/products/api', [\Modules\Products\App\Http\Controllers\ProductController::class, 'api'])->name('products.api');
    Route::get('admin/products/import', [\Modules\Products\App\Http\Controllers\ProductController::class, 'importForm'])->name('products.import.form');
    Route::get('admin/products/create', [\Modules\Products\App\Http\Controllers\ProductController::class, 'create'])->name('products.create');
    Route::post('admin/products', [\Modules\Products\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
    Route::post('admin/products/import', [\Modules\Products\App\Http\Controllers\ProductController::class, 'import'])->name('products.import');
    Route::get('admin/products/{model}', [\Modules\Products\App\Http\Controllers\ProductController::class, 'show'])->name('products.show');
    Route::get('admin/products/{model}/edit', [\Modules\Products\App\Http\Controllers\ProductController::class, 'edit'])->name('products.edit');
    Route::post('admin/products/{model}', [\Modules\Products\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
    Route::delete('admin/products/{model}', [\Modules\Products\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/services', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');
    Route::get('admin/services/api', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'api'])->name('services.api');
    Route::get('admin/services/create', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'create'])->name('services.create');
    Route::post('admin/services', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'store'])->name('services.store');
    Route::get('admin/services/{model}', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'show'])->name('services.show');
    Route::get('admin/services/{model}/edit', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'edit'])->name('services.edit');
    Route::post('admin/services/{model}', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'update'])->name('services.update');
    Route::delete('admin/services/{model}', [\Modules\Products\App\Http\Controllers\ServiceController::class, 'destroy'])->name('services.destroy');
});
