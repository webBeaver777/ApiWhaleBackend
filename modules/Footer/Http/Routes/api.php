<?php

use Illuminate\Support\Facades\Route;
use Modules\Footer\Http\Controllers\FooterController;

Route::apiResource('/footer', FooterController::class)->only(['index']);
