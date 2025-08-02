<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\LoginController;

Route::post('login', [LoginController::class, 'login']);
