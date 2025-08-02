<?php

use Illuminate\Support\Facades\Route;
use Modules\NotificationUsers\Http\Controllers\NotificationUsersController;

Route::get('notification_list', [NotificationUsersController::class, 'getList']);
Route::post('save_notification', [NotificationUsersController::class, 'saveList']);
Route::post('notification/unsubscribe', [NotificationUsersController::class, 'unsubscribe']);
