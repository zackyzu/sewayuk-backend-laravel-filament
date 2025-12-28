<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route Default Laravel (Untuk mengambil data user yang sedang login)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- AUTH ROUTES ---
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// --- API SEWAYUK APP (PUBLIC) ---
// (Public Routes)

// 1. List Semua Kendaraan & Brand
// GET
Route::get('/vehicles', [VehicleController::class, 'index']);
Route::get('/brands', [BrandController::class, 'index']);

// 2. Detail Satu Kendaraan & Brand
// GET
Route::get('/vehicles/{id}', [VehicleController::class, 'show']);
Route::get('/brands/{id}', [BrandController::class, 'show']);

//POST & GET Transactions
Route::post('/transactions', [TransactionController::class, 'store']);
Route::get('/transactions', [TransactionController::class, 'index']);