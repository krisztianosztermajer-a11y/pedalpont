<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Webshop
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/termek/{product}', [ShopController::class, 'show'])->name('products.show');

// Kosár
Route::get('/kosar', [CartController::class, 'index'])->name('cart');
Route::post('/kosar', [CartController::class, 'add'])->name('cart.add');
Route::patch('/kosar', [CartController::class, 'update'])->name('cart.update');
Route::delete('/kosar/{product}', [CartController::class, 'remove'])->name('cart.remove');

// Belépés / regisztráció (az admin is itt lép be)
Route::middleware('guest')->group(function () {
    Route::get('/belepes', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/belepes', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/regisztracio', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/regisztracio', [AuthController::class, 'register']);
});

// Bejelentkezett vásárló
Route::middleware('auth')->group(function () {
    Route::post('/kilepes', [AuthController::class, 'logout'])->name('logout');
    Route::get('/fiok', [AccountController::class, 'index'])->name('account');
    Route::get('/penztar', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/penztar', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/rendeles-leadva', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::post('/termekek', [AdminController::class, 'saveProduct'])->name('admin.products.store');
    Route::put('/termekek/{product}', [AdminController::class, 'saveProduct'])->name('admin.products.update');
    Route::delete('/termekek/{product}', [AdminController::class, 'deactivateProduct'])->name('admin.products.destroy');
    Route::patch('/rendelesek/{order}', [AdminController::class, 'orderStatus'])->name('admin.orders.status');
});
