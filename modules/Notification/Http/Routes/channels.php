<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Notification\Broadcasting\NotificationChannel;

Broadcast::channel('notification', NotificationChannel::class);
