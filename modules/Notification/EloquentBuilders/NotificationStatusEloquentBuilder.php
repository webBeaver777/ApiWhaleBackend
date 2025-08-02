<?php

declare(strict_types=1);

namespace Modules\Notification\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;

class NotificationStatusEloquentBuilder extends Builder
{
    /**
     * Filter by notification IDs.
     */
    public function notifications(array $ids): self
    {
        return $this->whereIn('notification_id', $ids);
    }

    /**
     * Filter by a user ID.
     */
    public function user(int $id): self
    {
        return $this->where('user_id', '=', $id);
    }
}
