<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\User\Models\User;

class UserActionHelper
{
    public static function handleLevel(User $user, $key, $value): void
    {
        if (null !== ($level = self::checkLevel($key, $value))) {
            $userLevelRepository = DB::connection('mongodb')
                ->collection('levels')
                ->where('user_id', $user->id);

            $userLevelRepository->update([
                'updated_at' => now()->toDateTimeString(),
                $key => $level,
            ], ['upsert' => true]);
        }
    }

    private static function checkLevel(string $key, $value): string|int|null
    {
        $configKey = sprintf('gamification-thresholds.%s', $key);

        $thresholds = config($configKey);

        if (empty($thresholds)) {
            throw ValidationException::withMessages([
                'message' => "UserAction: undefined config for `{$configKey}`",
            ]);
        }

        $thresholds = array_flip(array_combine(range(1, count($thresholds)), array_values($thresholds)));

        $limits = array_filter($thresholds, static fn ($key) => $key <= $value, ARRAY_FILTER_USE_KEY);

        if ($limits) {
            $max = max(array_keys($limits)); // get the max of remain keys.

            return $thresholds[$max];
        }

        return null;
    }
}
