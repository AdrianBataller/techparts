<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Productcontroller;

// Home Page
Route::get('/', [Productcontroller::class, 'index'])->name('home');

// Product Routes
Route::get('/viewproduct', [Productcontroller::class, 'index'])->name('product.view');
Route::get('/productview', [Productcontroller::class, 'product_manage'])->name('product.list');
Route::get('/products/add', [ProductController::class, 'product_create'])->name('product.create');
Route::post('/product/add', [ProductController::class, 'product_save'])->name('product.save');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('product.update');

Route::get('/product/{product_id}/edit', [ProductController::class, 'product_edit'])
    ->name('product.edit');

Route::put('/product/update/{product_id}', [ProductController::class, 'product_update'])
    ->name('product.update');

Route::delete('/product/{product_id}/delete', [ProductController::class, 'product_delete'])
    ->name('product.delete');

Route::get('/products/pdf', [ProductController::class, 'downloadPDF'])->name('products.pdf');
