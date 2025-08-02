<?php

declare(strict_types=1);

namespace Modules\Post\Enums;

enum PostCategoryTopic: string
{
    case News = 'news';
    case Academy = 'academy';

    case Events = 'events';

    /**
     * Returns a list of database IDs by a slug.
     */
    public static function getIDsBySlug(?string $slug): array
    {
        return match ($slug) {
            self::News->value => [1],
            self::Academy->value => [2, 3, 4],
            self::Events->value => [5],
            default => [],
        };
    }

    /**
     * Returns a list of database IDs by a slug.
     */
    public static function getSlugs(): array
    {
        return [
            self::News->value,
            self::Academy->value,
            self::Events->value,
        ];
    }
}
