<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ResellerTierController;
use App\Http\Controllers\ResellerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductReportController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Protected Application
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Main Navigation
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Language Switch
    |--------------------------------------------------------------------------
    */

    Route::post('/language/{locale}', function (string $locale) {

        if (!in_array($locale, ['id', 'en'], true)) {
            abort(404);
        }

        session(['locale' => $locale]);

        return redirect()->back();

    })->name('language.switch');


    /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */

    Route::resource('categories', CategoryController::class);

    // Product Report - harus sebelum resource products
    Route::get('/products/report/print', [ProductReportController::class, 'index'])
        ->name('products.report');

    Route::resource('products', ProductController::class);

    Route::resource('reseller-tiers', ResellerTierController::class);

    Route::resource('resellers', ResellerController::class);

    Route::resource('customers', CustomerController::class);


    /*
    |--------------------------------------------------------------------------
    | Future Modules
    |--------------------------------------------------------------------------
    */

    // Transactions, payments, shipments and inventory
    // will be registered here.

});
