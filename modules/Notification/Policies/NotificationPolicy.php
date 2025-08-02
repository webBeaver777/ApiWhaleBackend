<?php

declare(strict_types=1);

namespace Modules\Notification\Policies;

use Modules\User\Models\User;

class NotificationPolicy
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
     * Determine whether the user can view any tickets.
     */
    public function viewAny(User $user, int $userId): bool
    {
        return $user->id == $userId;
    }
}
