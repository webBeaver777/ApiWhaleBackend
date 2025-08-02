<?php

use Illuminate\Support\Facades\Route;
use Modules\About\Http\Controllers\AboutController;

Route::apiResource('/about', AboutController::class)->only(['index']);
