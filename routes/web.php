<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminLoginController;
/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login',

[AdminLoginController::class,'login']);

Route::post('/admin/login',

[AdminLoginController::class,'authenticate']);

Route::get('/admin/logout',

[AdminLoginController::class,'logout']);

Route::get('/', [HomeController::class, 'index']);

Route::get('/topup/{game}', [HomeController::class, 'topup'])->name('topup');

Route::post('/topup/{game}', [OrderController::class, 'store']);

Route::get('/success/{order}', [OrderController::class, 'success'])->name('success');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware('admin')

->prefix('admin')

->group(function(){

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('games', GameController::class);

    Route::resource('packages', PackageController::class);

    Route::resource('orders', OrderController::class);

});
