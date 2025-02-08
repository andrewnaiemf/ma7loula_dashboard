<?php

use Illuminate\Support\Facades\Route;
use Modules\Cars\App\Http\Controllers\CarsController;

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
    Route::resource('cars', CarsController::class)->names('cars');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/cars', [\Modules\Cars\App\Http\Controllers\CarController::class, 'index'])->name('cars.index');
    Route::get('admin/cars/api', [\Modules\Cars\App\Http\Controllers\CarController::class, 'api'])->name('cars.api');
    Route::get('admin/cars/create', [\Modules\Cars\App\Http\Controllers\CarController::class, 'create'])->name('cars.create');
    Route::post('admin/cars', [\Modules\Cars\App\Http\Controllers\CarController::class, 'store'])->name('cars.store');
    Route::get('admin/cars/{model}', [\Modules\Cars\App\Http\Controllers\CarController::class, 'show'])->name('cars.show');
    Route::get('admin/cars/{model}/edit', [\Modules\Cars\App\Http\Controllers\CarController::class, 'edit'])->name('cars.edit');
    Route::post('admin/cars/{model}', [\Modules\Cars\App\Http\Controllers\CarController::class, 'update'])->name('cars.update');
    Route::delete('admin/cars/{model}', [\Modules\Cars\App\Http\Controllers\CarController::class, 'destroy'])->name('cars.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/car-brands', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'index'])->name('car-brands.index');
    Route::get('admin/car-brands/api', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'api'])->name('car-brands.api');
    Route::get('admin/car-brands/create', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'create'])->name('car-brands.create');
    Route::post('admin/car-brands', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'store'])->name('car-brands.store');
    Route::get('admin/car-brands/{model}', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'show'])->name('car-brands.show');
    Route::get('admin/car-brands/{model}/edit', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'edit'])->name('car-brands.edit');
    Route::post('admin/car-brands/{model}', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'update'])->name('car-brands.update');
    Route::delete('admin/car-brands/{model}', [\Modules\Cars\App\Http\Controllers\CarBrandController::class, 'destroy'])->name('car-brands.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/car-models', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'index'])->name('car-models.index');
    Route::get('admin/car-models/api', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'api'])->name('car-models.api');
    Route::get('admin/car-models/create', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'create'])->name('car-models.create');
    Route::post('admin/car-models', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'store'])->name('car-models.store');
    Route::get('admin/car-models/{model}', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'show'])->name('car-models.show');
    Route::get('admin/car-models/{model}/edit', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'edit'])->name('car-models.edit');
    Route::post('admin/car-models/{model}', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'update'])->name('car-models.update');
    Route::delete('admin/car-models/{model}', [\Modules\Cars\App\Http\Controllers\CarModelController::class, 'destroy'])->name('car-models.destroy');
});
