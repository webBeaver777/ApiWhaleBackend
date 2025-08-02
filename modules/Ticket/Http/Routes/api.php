<?php

use Illuminate\Support\Facades\Route;
use Modules\Ticket\Http\Controllers\TicketController;
use Modules\Ticket\Http\Controllers\TicketMessageController;

Route::prefix('ticket')->group(function () {
    Route::post('create', [TicketController::class, 'create']);
    Route::get('topics', [TicketController::class, 'getTopics']);
    Route::get('faq', [TicketController::class, 'faq']);

    Route::middleware(['ticket_owner'])->group(function () {
        Route::post('{ticket}/close', [TicketController::class, 'close']);
        Route::post('{ticket}/feedback', [TicketController::class, 'feedback']);
    });
});

Route::apiResource('tickets', TicketController::class)->only('index', 'show');
// Route::apiResource('tickets.messages', TicketMessageController::class)->only('index');

Route::get('ticket/{ticket}/messages', [TicketMessageController::class, 'index']);
Route::post('ticket/{ticket}/send-message', [TicketMessageController::class, 'sendMessage']);
Route::post('/ticket/make-read', [TicketMessageController::class, 'makeRead']);
