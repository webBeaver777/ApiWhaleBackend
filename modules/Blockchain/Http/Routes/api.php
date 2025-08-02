<?php

use Illuminate\Support\Facades\Route;
use Modules\Blockchain\Http\Controllers\BlockchainController;

Route::apiResource('/blockchain/{account}', BlockchainController::class)->only(['index']);

Route::post('/user-sign/{account}', [BlockchainController::class, 'getSignUser']);
Route::post('/get-upliners', [BlockchainController::class, 'getUpliners']);
