<?php

use Illuminate\Support\Facades\Route;
use Modules\SmartContract\Http\Controllers\SmartContractController;

Route::get('smart-contract', [SmartContractController::class, 'index']);
