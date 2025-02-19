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

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/users', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('admin/users/api', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'api'])->name('users.api');
    Route::get('admin/users/create', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'create'])->name('users.create');
    Route::post('admin/users', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::get('admin/users/{model}', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'show'])->name('users.show');
    Route::get('admin/users/{model}/edit', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::post('admin/users/{model}', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::delete('admin/users/{model}', [\Modules\Accounts\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/addresses', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'index'])->name('addresses.index');
    Route::get('admin/addresses/api', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'api'])->name('addresses.api');
    Route::get('admin/addresses/create', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'create'])->name('addresses.create');
    Route::post('admin/addresses', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'store'])->name('addresses.store');
    Route::get('admin/addresses/{model}', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'show'])->name('addresses.show');
    Route::get('admin/addresses/{model}/edit', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'edit'])->name('addresses.edit');
    Route::post('admin/addresses/{model}', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'update'])->name('addresses.update');
    Route::delete('admin/addresses/{model}', [\Modules\Accounts\App\Http\Controllers\AddressController::class, 'destroy'])->name('addresses.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/clients', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'index'])->name('clients.index');
    Route::get('admin/clients/api', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'api'])->name('clients.api');
    Route::get('admin/clients/create', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'create'])->name('clients.create');
    Route::post('admin/clients', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'store'])->name('clients.store');
    Route::get('admin/clients/{model}', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'show'])->name('clients.show');
    Route::get('admin/clients/{model}/edit', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'edit'])->name('clients.edit');
    Route::post('admin/clients/{model}', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'update'])->name('clients.update');
    Route::delete('admin/clients/{model}', [\Modules\Accounts\App\Http\Controllers\ClientController::class, 'destroy'])->name('clients.destroy');
});

Route::middleware(['auth', 'splade', 'verified'])->name('admin.')->group(function () {
    Route::get('admin/workers', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'index'])->name('workers.index');
    Route::get('admin/workers/api', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'api'])->name('workers.api');
    Route::get('admin/workers/create', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'create'])->name('workers.create');
    Route::post('admin/workers', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'store'])->name('workers.store');
    Route::get('admin/workers/{model}', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'show'])->name('workers.show');
    Route::get('admin/workers/{model}/edit', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'edit'])->name('workers.edit');
    Route::post('admin/workers/{model}', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'update'])->name('workers.update');
    Route::delete('admin/workers/{model}', [\Modules\Accounts\App\Http\Controllers\WorkerController::class, 'destroy'])->name('workers.destroy');
});
