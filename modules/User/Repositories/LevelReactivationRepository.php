<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use Modules\User\Models\LevelReactivation;
use Modules\User\Models\User;

class LevelReactivationRepository
{
    /**
     * Get a user's level reactivation status.
     */
    public function getByUser(User $user): ?LevelReactivation
    {
        return LevelReactivation::where('user_id', $user->id)->first();
    }

    /**
     * Update or create a user's level reactivation status.
     */
    public function updateOrCreate(User $user, bool $reactivated): LevelReactivation
    {
        return LevelReactivation::updateOrCreate(
            ['user_id' => $user->id],
            ['reactivated' => $reactivated]
        );
    }
}