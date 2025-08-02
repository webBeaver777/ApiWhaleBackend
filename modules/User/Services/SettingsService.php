<?php

declare(strict_types=1);

namespace Modules\User\Services;

class SettingsService
{
    public function store($user, array $data)
    {
        return $user->settings()->updateOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'privacy' => $data,
            ]
        );
    }
}
