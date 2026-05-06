<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\HomeController; 
use App\Http\Controllers\Admin\ReferralCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::controller(LoginController::class)->group(function () {
        Route::get('login-form', 'showLoginForm')->name('login-Form');
        Route::post('login', 'login')->name('post-login');
        Route::post('logout', 'logout')->name('logout');
    });

    Route::middleware(['auth:admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [HomeController::class, 'home'])->name('home');

        // Admin Profile
        Route::get('/profile', [HomeController::class, 'profile'])->name('profile-page');
        Route::put('/profile_update/{id}', [HomeController::class, 'update'])->name('update-profile-page');
        Route::put('change-password', [HomeController::class, 'validatepassword'])->name('change-password-page');

       
        // Referral Codes management
        Route::prefix('referral-codes')->name('referral-codes.')->group(function () {
            Route::get('/', [ReferralCodeController::class, 'index'])->name('index');
            Route::get('/create', [ReferralCodeController::class, 'create'])->name('create');
            Route::post('/', [ReferralCodeController::class, 'store'])->name('store');
            Route::get('/{referralCode}/edit', [ReferralCodeController::class, 'edit'])->name('edit');
            Route::put('/{referralCode}', [ReferralCodeController::class, 'update'])->name('update');
            Route::delete('/{referralCode}', [ReferralCodeController::class, 'destroy'])->name('destroy');
            Route::post('/{referralCode}/toggle', [ReferralCodeController::class, 'toggle'])->name('toggle');
            Route::get('/{referralCode}/usages', [ReferralCodeController::class, 'usages'])->name('usages');
        });
    });
});
