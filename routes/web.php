<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/category', [CategoryController::class, 'category'])->name('category');

Route::post('/store', [CategoryController::class, 'store'])->name('store');
Route::post('/update/{id}', [CategoryController::class, 'update'])->name('update');
Route::get('delete/{id}', [CategoryController::class, 'delete'])->name('delete');


Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');

Route::get('/subcategy', [SubcategoryController::class, 'index'])->name('subcategory');
Route::post('/subcategory/store', [SubcategoryController::class, 'store'])->name('subcategory.store');
Route::post('/subcategory/update/{id}', [SubcategoryController::class, 'update'])->name('subcategory.update');
Route::get('/subcategory/delete/{id}', [SubcategoryController::class, 'delete'])->name('subcategory.delete');

Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubcategories']);
