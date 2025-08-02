<?php

use Illuminate\Support\Facades\Route;
use Modules\Variable\Http\Controllers\VariableController;

Route::apiResource('variables', VariableController::class)->only('index');
