<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController; // <--- DÒNG NÀY BỊ THIẾU

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes for authentication
Route::post('/register', [AuthController::class, 'register']); // <--- DÒNG NÀY BỊ THIẾU
Route::post('/login', [AuthController::class, 'login']);       // <--- DÒNG NÀY BỊ THIẾU

// Protected route (requires a valid token)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});