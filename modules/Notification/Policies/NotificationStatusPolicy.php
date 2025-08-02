<?php

declare(strict_types=1);

namespace Modules\Notification\Policies;

use Illuminate\Database\Eloquent\Collection;
use Modules\Notification\Models\Notification;
use Modules\User\Models\User;

class NotificationStatusPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user): ?bool
    {
        if ($user->id == 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Notification $notification): bool
    {
        return $notification->user_id == null || $notification->user_id == $user->id;
    }

    /**
     * Determine whether the user can create many models.
     *
     * @param  Collection<Notification>  $notifications
     */
    public function createMany(User $user, Collection $notifications): bool
    {
        foreach ($notifications as $notification) {
            if ($notification->user_id != null && $notification->user_id != $user->id) {
                return false;
            }
        }

        return true;
    }
}
