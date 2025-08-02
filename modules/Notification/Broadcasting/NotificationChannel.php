<?php

declare(strict_types=1);

namespace Modules\Notification\Broadcasting;

use Modules\User\Models\User;

class NotificationChannel
{
    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user): bool
    {
        return true;
    }
}
