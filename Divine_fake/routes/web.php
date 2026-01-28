<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Models\Product;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\VnpayController;

// OAuth Google
Route::get('/auth/google', [AuthController::class, 'redirect'])
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [AuthController::class, 'callback'])
    ->name('auth.google.callback');
Route::post('/logout', function (Request $request) {
    $redirect = $request->input('redirect', url()->previous());

    Auth::logout();
    $request->session()->regenerateToken();
    return redirect($redirect);
})->name('logout');
//Cái này là route cho user cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

//Route category
Route::get('category/{slug}', [CategoryController::class, 'show']) ->name('category.show');
Route::get('/', [HomeController::class, 'index'])->name('home');

//route product
Route::get('/product/{slug}', [ProductController::class, 'show'])
    ->name('product.show');

Route::post('/checkout', [CheckoutController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');


//test vnpay
// Route::get('/test-vnpay-config', function () {
//     return [
//         'tmn' => config('vnpay.tmn_code'),
//         'url' => config('vnpay.url'),
//         'return' => config('vnpay.return_url'),
//     ];
// });

Route::get('/payment/vnpay/{orderCode}', [VnpayController::class, 'pay'])
    ->name('vnpay.pay');

Route::get('/payment/vnpay/callback', [VnpayController::class, 'vnpayReturn'])
    ->name('vnpay.return');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');

        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

