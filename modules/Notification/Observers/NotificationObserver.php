<?php

declare(strict_types=1);

namespace Modules\Notification\Observers;

use Modules\Notification\Models\Notification;

class NotificationObserver
{
    public function created(Notification $notification): void
    {
        // do something
    }

    public function deleting(Notification $notification): void
    {
        // do something
    }
}
