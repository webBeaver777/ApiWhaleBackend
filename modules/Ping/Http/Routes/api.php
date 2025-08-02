<?php

use Illuminate\Support\Facades\Route;
use Modules\Ping\Http\Controllers\PingController;

Route::any('ping', PingController::class);
