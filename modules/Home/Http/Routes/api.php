<?php

use Illuminate\Support\Facades\Route;
use Modules\Home\Http\Controllers\HomeController;

Route::get('public/profile/{name}', [HomeController::class, 'profile']);
Route::get('public/dashboards/{name}', [HomeController::class, 'dashboards']);
Route::get('public/publications/{name}', [HomeController::class, 'publications']);

Route::post('public/dashboards/{name}', [HomeController::class, 'update']);
