<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReaderController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Halaman pembeli
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/books/{book}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/books/{book}/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/books/{book}/checkout', [ShopController::class, 'purchase'])->name('shop.purchase');

// Halaman admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/books');
    Route::resource('books', BookController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
    Route::get('readers', [ReaderController::class, 'index'])->name('readers.index');
});
