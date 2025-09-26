<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ProductsController;



/*
|--------------------------------------------------------------------------
| Web Rout//form edit kategori
es
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//categorie route
//Tampilkan semua kategori
Route::get('/category', [CategoriesController::class, 'index'])->name('category.index');
//menambahkan form create
Route::get('/category/create', [CategoriesController::class, 'create'])->name('category.create');
//memproses menyimpanan kategori baru
Route::post('/category', [CategoriesController::class, 'store'])->name('category.store');
//form edit kategori
Route::get('/category/{id}/edit', [CategoriesController::class, 'edit'])->name('category.edit');
//update kategori
Route::put('/category/{id}', [CategoriesController::class, 'update'])->name('category.update');
//hapus kategori
Route::delete('/category/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');


//costumer route
//Tampilkan semua kategori
Route::get('/customer', [CustomersController::class, 'index'])->name('customer.index');
//menambahkan form create
Route::get('/customer/create', [CustomersController::class, 'create'])->name('customer.create');
//memproses menyimpanan kategori baru
Route::post('/customer', [CustomersController::class, 'store'])->name('customer.store');
//form edit kategori
Route::get('/customer/{id}/edit', [CustomersController::class, 'edit'])->name('customer.edit');
//update kategori
Route::put('/customer/{id}', [CustomersController::class, 'update'])->name('customer.update');
//hapus kategori
Route::delete('/customer/{id}', [CustomersController::class, 'destroy'])->name('customer.destroy');


//product route
// Menampilkan daftar produk
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');

// Menampilkan formulir untuk membuat produk baru
Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');

// Memproses penyimpanan produk baru
Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
