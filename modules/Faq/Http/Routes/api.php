<?php

use Illuminate\Support\Facades\Route;
use Modules\Faq\Http\Controllers\FaqController;

Route::apiResource('faq', FaqController::class)->only('index');
