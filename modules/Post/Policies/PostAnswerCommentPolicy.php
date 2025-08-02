<?php

declare(strict_types=1);

namespace Modules\Post\Policies;

use Modules\User\Models\User;

class PostAnswerCommentPolicy
{
    /**
     * Determine whether the user can view any tickets.
     */
    public function canUse(User $user, int $user_id): bool
    {
        return $user->id == $user_id;
    }
}
