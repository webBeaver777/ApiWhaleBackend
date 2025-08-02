<?php

use Illuminate\Support\Facades\Route;
use Modules\Profile\Http\Controllers\ProfileController;

Route::get('profile/{user_id?}', [ProfileController::class, 'getProfile']);
Route::post('profile', [ProfileController::class, 'setProfile']);
