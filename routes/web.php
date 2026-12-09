<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home']);
Route::get('/cart', [ShopController::class, 'cart']);
Route::post('/cart/{id}', [ShopController::class, 'add'])->whereNumber('id');
Route::post('/cart/{id}/remove', [ShopController::class, 'remove'])->whereNumber('id');
Route::post('/checkout', [ShopController::class, 'checkout']);
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::post('/contact', [ContactController::class, 'store']);
Route::view('/thank-you', 'thanks');

Route::view('/admin/login', 'admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:5,1');
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/logout', [AdminController::class, 'logout']);
