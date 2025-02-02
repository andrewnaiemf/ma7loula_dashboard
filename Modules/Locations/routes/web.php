<?php

use Illuminate\Support\Facades\Route;
use Modules\Locations\App\Http\Controllers\LocationsController;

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
    Route::resource('locations', LocationsController::class)->names('locations');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/states', [\Modules\Locations\App\Http\Controllers\StateController::class, 'index'])->name('states.index');
    Route::get('admin/states/api', [\Modules\Locations\App\Http\Controllers\StateController::class, 'api'])->name('states.api');
    Route::get('admin/states/create', [\Modules\Locations\App\Http\Controllers\StateController::class, 'create'])->name('states.create');
    Route::post('admin/states', [\Modules\Locations\App\Http\Controllers\StateController::class, 'store'])->name('states.store');
    Route::get('admin/states/{model}', [\Modules\Locations\App\Http\Controllers\StateController::class, 'show'])->name('states.show');
    Route::get('admin/states/{model}/edit', [\Modules\Locations\App\Http\Controllers\StateController::class, 'edit'])->name('states.edit');
    Route::post('admin/states/{model}', [\Modules\Locations\App\Http\Controllers\StateController::class, 'update'])->name('states.update');
    Route::delete('admin/states/{model}', [\Modules\Locations\App\Http\Controllers\StateController::class, 'destroy'])->name('states.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/cities', [\Modules\Locations\App\Http\Controllers\CityController::class, 'index'])->name('cities.index');
    Route::get('admin/cities/api', [\Modules\Locations\App\Http\Controllers\CityController::class, 'api'])->name('cities.api');
    Route::get('admin/cities/create', [\Modules\Locations\App\Http\Controllers\CityController::class, 'create'])->name('cities.create');
    Route::post('admin/cities', [\Modules\Locations\App\Http\Controllers\CityController::class, 'store'])->name('cities.store');
    Route::get('admin/cities/{model}', [\Modules\Locations\App\Http\Controllers\CityController::class, 'show'])->name('cities.show');
    Route::get('admin/cities/{model}/edit', [\Modules\Locations\App\Http\Controllers\CityController::class, 'edit'])->name('cities.edit');
    Route::post('admin/cities/{model}', [\Modules\Locations\App\Http\Controllers\CityController::class, 'update'])->name('cities.update');
    Route::delete('admin/cities/{model}', [\Modules\Locations\App\Http\Controllers\CityController::class, 'destroy'])->name('cities.destroy');
});
