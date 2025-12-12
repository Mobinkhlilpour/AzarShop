<?php

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {


    // ثبت‌نام مرحله‌ای با OTP

    Route::prefix('register')->group(function () {

        Route::get('/', [\App\Http\Controllers\Auth\RigesterUserController::class, 'showForm'])->name('register');
        Route::post('/', [\App\Http\Controllers\Auth\RigesterUserController::class, 'Rigester'])->name('register.store');
        Route::get('/verify', [\App\Http\Controllers\Auth\VerifyCodeRegisterController::class, 'showVerifyForm'])->name('verify.show');
        Route::post('/verify', [\App\Http\Controllers\Auth\VerifyCodeRegisterController::class, 'verifyOTP'])->name('verify.OTP');
        Route::get('/resend-otp', [\App\Http\Controllers\Auth\VerifyCodeRegisterController::class, 'resendOTP'])->name('resend.OTP');

    });


    Route::prefix('login')->group(function () {

        Route::get('/' , [App\Http\Controllers\Auth\LoginController::class , 'LoginFront'])->name('login.Show');
        Route::post('/' , [App\Http\Controllers\Auth\LoginController::class , 'sendCode'])->name('login.store');

        Route::get('/verify', [\App\Http\Controllers\Auth\VerifyCodeController::class, 'showVerifyForm'])->name('login.verify.show');
        Route::post('/verify', [\App\Http\Controllers\Auth\VerifyCodeController::class, 'verifyOTP'])->name('login.verify.OTP');

        Route::get('/resend-otp', [\App\Http\Controllers\Auth\VerifyCodeController::class, 'resendOTP'])->name('login.resend.OTP');

    });





});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\LogoutController::class, 'logout'])->name('logout');
});
