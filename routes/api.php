<?php

use App\Http\Controllers\ReferralCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('api.key')->group(function () {
    Route::post('codes/redeem', [ReferralCodeController::class, 'redeem'])->name('codes.redeem');
    Route::apiResource('codes', ReferralCodeController::class)->parameters(['codes' => 'referralCode']);
    Route::get('codes/{referralCode}/usages', [ReferralCodeController::class, 'usages'])->name('codes.usages');
});
