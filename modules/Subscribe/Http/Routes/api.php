<?php

use Illuminate\Support\Facades\Route;
use Modules\Subscribe\Http\Controllers\SubscribeController;

Route::post('user/follow', [SubscribeController::class, 'follow']);
Route::post('user/unfollow', [SubscribeController::class, 'unfollow']);
Route::post('user/unlink', [SubscribeController::class, 'unlink']);
Route::post('user/block', [SubscribeController::class, 'block']);
Route::post('user/unblock', [SubscribeController::class, 'unblock']);
Route::get('user/followers', [SubscribeController::class, 'followers']);
Route::get('user/getBlockers', [SubscribeController::class, 'getBlockers']);
Route::get('user/following', [SubscribeController::class, 'following']);
// Route::get('/user/block-status', [SubscribeController::class, 'blockStatus']);
