<?php

use Illuminate\Support\Facades\Route;
use Modules\Transaction\Http\Controllers\TransactionController;

Route::get('/transactions/get', [TransactionController::class, 'getTransaction']);
Route::post('/transactions/send-transaction', [TransactionController::class, 'saveTransaction']);

Route::apiResources([
    'transactions' => TransactionController::class,
], [
    'only' => ['index'],
]);
