<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Container\Attributes\Auth;

Route::get('/', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class,'me']);
    Route::get('/logout', [AuthController::class,'logout']);
    Route::get('/refresh', [AuthController::class,'refresh']);
});