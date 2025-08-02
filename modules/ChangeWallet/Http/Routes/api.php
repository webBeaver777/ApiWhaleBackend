<?php

use Illuminate\Support\Facades\Route;
use Modules\ChangeWallet\Http\Controllers\ChangeWalletAppealController;
use Modules\ChangeWallet\Http\Controllers\ChangeWalletAppealMessageController;
use Modules\ChangeWallet\Http\Controllers\ChangeWalletController;

Route::middleware('auth.remember_token')->group(function () {
    Route::group(['prefix' => 'inner-balance'], static function () {
        Route::match(['get', 'put'], 'wallet', [ChangeWalletController::class, 'updateChangeWallet']);
        Route::put('update', [ChangeWalletController::class, 'updateInnerBalance']);

        Route::group(['prefix' => 'appeal'], static function () {
            Route::get('/', [ChangeWalletAppealController::class, 'index']);
            Route::get('/{id}', [ChangeWalletAppealController::class, 'getById']);
            Route::post('create', [ChangeWalletAppealController::class, 'create']);

            Route::group(['prefix' => 'messages'], static function () {
                Route::get('/{change_wallet_appeal}/index', [ChangeWalletAppealMessageController::class, 'index']);
                Route::post('/{change_wallet_appeal}/sendMessage', [ChangeWalletAppealMessageController::class, 'sendMessage']);
            });
        });
    });
});

Route::get('inner-balance/check-account', [ChangeWalletController::class, 'checkAccount']);
