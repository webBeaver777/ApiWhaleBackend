<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\NotificationController;
use Modules\Admin\Http\Controllers\PostController;

Route::resource('posts', PostController::class)->names('admin.posts');
Route::resource('notifications', NotificationController::class)->names('admin.notifications');
