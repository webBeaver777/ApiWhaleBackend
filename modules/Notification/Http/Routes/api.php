<?php

use Illuminate\Support\Facades\Route;
use Modules\Notification\Http\Controllers\NotificationController;
use Modules\Notification\Http\Controllers\NotificationStatusBulkController;
use Modules\Notification\Http\Controllers\NotificationStatusController;

Route::middleware(['auth.remember_token'])->group(function () {
    Route::apiResource('notifications', NotificationController::class)->only('index');
    Route::apiResource('notifications.statuses', NotificationStatusController::class)->only('store');
    Route::post('notifications/statuses', [NotificationStatusBulkController::class, 'store']);
    Route::get('notifications/types', [NotificationController::class, 'types']);
});

Route::post('notifications/push', [NotificationController::class, 'push'])->middleware('client.access');
