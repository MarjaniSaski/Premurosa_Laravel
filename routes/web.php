<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NewProductController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\VoucherWebController;

// Redirect root ke halaman login
Route::get('/', [LoginController::class, 'showForm'])->name('login');

//Admin Routes
Route::get('/login', [LoginController::class, 'showForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register']);

//Admin Dashboard
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

//Admin Product
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::delete('/products/{kd_produk}', [ProductController::class, 'destroy']);
Route::get('/products/{kd_produk}/edit', [ProductController::class, 'edit']);
Route::put('/products/{kd_produk}', [ProductController::class, 'update']);

//NewProduct Routes
Route::get('/newproduct', [NewProductController::class, 'index'])->name('newproduct.index');
Route::get('/newproduct/create', [NewProductController::class, 'create'])->name('newproduct.create');
Route::post('/newproduct', [NewProductController::class, 'store'])->name('newproduct.store');
Route::get('/newproduct/{id}/edit', [NewProductController::class, 'edit'])->name('newproduct.edit');
Route::put('/newproduct/{id}', [NewProductController::class, 'update'])->name('newproduct.update');
Route::delete('/newproduct/{id}', [NewProductController::class, 'destroy'])->name('newproduct.destroy');

// Route::get('/reset-products', function () {
//     session()->forget('products');
//     return 'Produk direset!';
// });


//Admin Group: Voucher
Route::prefix('admin')->name('admin.')->group(function () {
    // Voucher routes
    Route::get('/voucher', [VoucherController::class, 'index'])->name('voucher.index');
    Route::post('/voucher', [VoucherController::class, 'store'])->name('voucher.store');
    Route::get('/voucher/edit/{voucher_code}', [VoucherController::class, 'edit'])->name('voucher.edit');
    Route::put('/voucher/{voucher_code}', [VoucherController::class, 'update'])->name('voucher.update');
    Route::delete('/voucher/{voucher_code}', [VoucherController::class, 'destroy'])->name('voucher.destroy');
});


//Admin API: Create
Route::get('/products/create-api', function () {
    return view('products.tambah_produk_api'); 
});


//Admin API: Update
Route::get('/products/edit-api', function () {
    return view('products.edit_produk_api');
});

//Admin API: Index
Route::get('/products/api-list', function () {
    return view('products.index_produk_api');
});

// API: Voucher
Route::prefix('admin/voucher')->name('admin.voucher.')->group(function () {
    Route::get('/', [VoucherWebController::class, 'index'])->name('index');
    Route::post('/', [VoucherWebController::class, 'store'])->name('store');
    Route::get('/edit/{voucher_code}', [VoucherWebController::class, 'edit'])->name('edit');
    Route::put('/update/{voucher_code}', [VoucherWebController::class, 'update'])->name('update');
    Route::delete('/delete/{voucher_code}', [VoucherWebController::class, 'destroy'])->name('destroy');
});




