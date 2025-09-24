<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

// Route::get('/products', function () {
//     return ProductResource::collection(Product::paginate(10));
// });   // ambil semua produk
// Route::post('/products', [ProductController::class, 'store']);  // tambah produk
// Route::get('/products/{id}', [ProductController::class, 'show']); // ambil 1 produk
// Route::put('/products/{id}', [ProductController::class, 'update']); // update produk
// Route::delete('/products/{id}', [ProductController::class, 'destroy']); // hapus produk
// Route::get('/products/search/{name}', [ProductController::class, 'search']);
// Route::get('/products-paginate', [ProductController::class, 'paginate']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

// Route publik (tanpa login)
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{category}', [CategoryController::class, 'show']);
Route::get('categories/{category}/products', [CategoryController::class, 'products']);

// Route khusus admin (butuh login + role admin)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('categories', [CategoryController::class, 'store']);
    Route::put('categories/{category}', [CategoryController::class, 'update']);
    Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// contoh route yang butuh login
Route::get('/profile', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//tambah ke keranjang
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('cart', CartController::class);
});
