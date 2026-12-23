<?php

use App\Http\Controllers\UmkmPreviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('menu.show', 'A01'));

Route::get('/menu/{table?}', [UmkmPreviewController::class, 'showMenu'])->name('menu.show');
Route::post('/cart/add', [UmkmPreviewController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [UmkmPreviewController::class, 'cart'])->name('cart.index');
Route::post('/checkout', [UmkmPreviewController::class, 'checkout'])->name('checkout.store');
Route::get('/invoice/{code}', [UmkmPreviewController::class, 'invoice'])->name('invoice.show');

Route::patch('/cart/{id}', [UmkmPreviewController::class, 'updateCartItem'])->name('cart.update');
Route::delete('/cart/{id}', [UmkmPreviewController::class, 'removeFromCart'])->name('cart.remove');
Route::delete('/cart', [UmkmPreviewController::class, 'clearCart'])->name('cart.clear');


