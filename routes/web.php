<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    //return view('welcome');
    echo "Welcome to 5twin3";

});
Route::get('/home', [App\Http\Controllers\CategoryController::class, 'home'])->name('home');
Route::get('/products/{id}', [App\Http\Controllers\ProductController::class, 'index'])->name('products.show');
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');