<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);


// index adalah method di ProductController
Route::resource('products', ProductController::class);

// index di OderController
Route::resource('orders', App\Http\Controllers\OrderController::class);


// index di CustomerController
Route::resource('customers', CustomerController::class);
