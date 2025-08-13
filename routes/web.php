<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function(){
    Route::get('/login', [AuthController::class,'login'])->name('login');
    Route::post('/login', [AuthController::class,'loginPost'])->name('loginPost');

    Route::get('/', [AuthController::class,'register'])->name('register');
    Route::post('/', [AuthController::class,'registerPost'])->name('registerPost');

});

Route::middleware('auth')->group(function(){
    
Route::get('/home', function(){
    return view('home');
})->middleware('auth')->name('home');

Route::post('/logout', [AuthController::class,'logout'])->name('logout');
});


Route::get('/resetpassword', [ForgotPasswordController::class,'forgetPassword'])->name('resetPassword');
Route::post('/resetpassword', [ForgotPasswordController::class,'forgetPasswordPost'])->name('resetPasswordPost');