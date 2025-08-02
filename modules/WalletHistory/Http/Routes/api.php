<?php

use Illuminate\Support\Facades\Route;
use Modules\WalletHistory\Http\Controllers\WalletHistoryController;

Route::middleware('auth.remember_token')->group(function () {
    Route::apiResource('wallet-history', WalletHistoryController::class)
        ->only(['index']);

    Route::apiResource('wallet-history', WalletHistoryController::class)
        ->only(['store']);
});
