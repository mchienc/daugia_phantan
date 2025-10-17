<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Route công khai, ai cũng có thể xem
Route::get('/products', [ProductController::class, 'index']);

// Route cần xác thực để bảo vệ
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
});