<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\LevelReactivationController;
use Modules\User\Http\Controllers\UserController;

Route::middleware('auth.remember_token')->group(function () {
    Route::apiResource('users', UserController::class)->only(['index', 'show']);

    Route::group(['prefix' => 'user'], function () {
        Route::get('privacy', [UserController::class, 'privacyShow']);
        Route::post('privacy', [UserController::class, 'privacyStore']);

        Route::get('level-reactivation', [LevelReactivationController::class, 'getStatus']);
        Route::post('level-reactivation', [LevelReactivationController::class, 'updateStatus']);
    });

    Route::get('/users/methods/myfollowers', [UserController::class, 'getMyFollowers']);

    Route::post('/users/methods/updateEmail', [UserController::class, 'updateEmail']);
});

Route::post('/users/methods/islevelactive', [UserController::class, 'isLevelActive']);
Route::post('/users/methods/setlevel', [UserController::class, 'setLevel']);
Route::post('/users/methods/get-level', [UserController::class, 'getLevel']);

Route::post('/users/methods/getaccaount', [UserController::class, 'showAccount']);
Route::get('/users/methods/isaccount', [UserController::class, 'isAccount']);
Route::get('/users/methods/transactions', [UserController::class, 'userTransactions']);
Route::post('/users/methods/get-accounts', [UserController::class, 'getAccounts']);
Route::post('/users/methods/getparentscount', [UserController::class, 'getParentsCount']);
Route::get('/users/methods/userChildren', [UserController::class, 'userChildren']);
Route::get('/users/methods/userbywallet', [UserController::class, 'getUserByWallet']);
Route::post('/users/methods/get-structure-followers', [UserController::class, 'getStructureFollowers']);
