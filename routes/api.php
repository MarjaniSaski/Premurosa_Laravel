<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductAPIController;
use App\Http\Controllers\API\VoucherAPIController;
use App\Http\Controllers\API\NewProductApiController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource ('products', 'App\Http\Controllers\Api\ProductController');

Route::apiResource('products', ProductAPIController::class);

Route::get('/vouchers', [VoucherAPIController::class, 'index']);
Route::get('/vouchers/{id}', [VoucherAPIController::class, 'show']);
Route::post('/vouchers', [VoucherAPIController::class, 'store']);
Route::put('/vouchers/{id}', [VoucherAPIController::class, 'update']);
Route::delete('/vouchers/{id}', [VoucherAPIController::class, 'destroy']);
Route::get('/vouchers/validate/{voucher_code}', [VoucherAPIController::class, 'validateVoucher']);

Route::apiResource('newproducts', NewProductApiController::class);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // User CRUD
    Route::get('/users', [UserController::class, 'index']);       // baca semua atau baca diri sendiri
    Route::get('/users/{id}', [UserController::class, 'show']);   // baca per user
    Route::put('/users/{id}', [UserController::class, 'update']); // update
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // delete

     // AuthController routes
    Route::post('/logout', [AuthController::class, 'logout']);

    // Routes untuk order
    Route::apiResource('orders', OrderController::class);
});

?>
