<?php

declare(strict_types=1);

namespace Modules\User\Enums;

enum Privacy: string
{
    case All = 'all';
    case Followers = 'followers';
    case Me = 'me';

    /**
     * Returns a list of database IDs by a slug.
     */
    public static function get(?string $slug): int
    {
        return match ($slug) {
            self::All->value => 0,
            self::Followers->value => 1,
            self::Me->value => 2,
            default => 2,
        };
    }
}
