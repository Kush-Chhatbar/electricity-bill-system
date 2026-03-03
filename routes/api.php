<?php

use App\Http\Controllers\Api\Admin\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('admin')->group(function () {
    Route::post('/register', [AdminController::class, 'register']);
    Route::post('/login', [AdminController::class, 'login']);
});

// Electricity bill calculation API
Route::post('/bill/calculate', [\App\Http\Controllers\BillController::class, 'calculate']);

// Electricity bill image upload API
Route::prefix('bill/image')->group(function () {
    Route::post('/upload', [\App\Http\Controllers\BillImageController::class, 'upload']);
    Route::get('/retrieve/{filename}', [\App\Http\Controllers\BillImageController::class, 'retrieve']);
    Route::delete('/delete/{filename}', [\App\Http\Controllers\BillImageController::class, 'delete']);
});