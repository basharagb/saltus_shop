<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Vendor\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop Pages
Route::view('/shop', 'pages.shop')->name('shop');
Route::view('/stores', 'pages.stores')->name('stores');

// Company Pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/orders', 'pages.orders')->name('orders');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/delivery', 'pages.delivery')->name('delivery');
Route::view('/return', 'pages.return')->name('return');
Route::view('/cancellation', 'pages.cancellation')->name('cancellation');

// Vendor Dashboard Routes
Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/media', [DashboardController::class, 'media'])->name('media');
    Route::get('/articles', [DashboardController::class, 'articles'])->name('articles');
    Route::get('/products', [DashboardController::class, 'products'])->name('products');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
    Route::get('/withdrawal', [DashboardController::class, 'withdrawal'])->name('withdrawal');
    Route::get('/coupons', [DashboardController::class, 'coupons'])->name('coupons');
    Route::get('/store-vendors', [DashboardController::class, 'storeVendors'])->name('store-vendors');
    Route::get('/customers', [DashboardController::class, 'customers'])->name('customers');
    Route::get('/reviews', [DashboardController::class, 'reviews'])->name('reviews');
    Route::get('/refund', [DashboardController::class, 'refund'])->name('refund');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::get('/capability', [DashboardController::class, 'capability'])->name('capability');
});
