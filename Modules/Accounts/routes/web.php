<?php

use Illuminate\Support\Facades\Route;
use Modules\Accounts\App\Http\Controllers\AccountsController;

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
    Route::resource('accounts', AccountsController::class)->names('accounts');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/vendors', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'index'])->name('vendors.index');
    Route::get('admin/vendors/api', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'api'])->name('vendors.api');
    Route::get('admin/vendors/create', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'create'])->name('vendors.create');
    Route::post('admin/vendors', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'store'])->name('vendors.store');
    Route::get('admin/vendors/{model}', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'show'])->name('vendors.show');
    Route::get('admin/vendors/{model}/edit', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'edit'])->name('vendors.edit');
    Route::post('admin/vendors/{model}', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'update'])->name('vendors.update');
    Route::delete('admin/vendors/{model}', [\Modules\Accounts\App\Http\Controllers\VendorController::class, 'destroy'])->name('vendors.destroy');
});
