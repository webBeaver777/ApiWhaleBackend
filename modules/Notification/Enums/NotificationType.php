<?php

declare(strict_types=1);

namespace Modules\Notification\Enums;

enum NotificationType: string
{
    case General = 'general';

    /**
     * Returns a list of slugs.
     */
    public static function getSlugs(): array
    {
        return [
            self::General->value,
        ];
    }
}
