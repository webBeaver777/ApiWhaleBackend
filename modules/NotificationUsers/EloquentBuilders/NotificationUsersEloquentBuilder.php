<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\EloquentBuilders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NotificationUsersEloquentBuilder extends Builder
{
    /**
     * Load statuses.
     */
    public function withStatuses(?int $userId = null): self
    {
        if (is_null($userId)) {
            return $this->with('statuses');
        } else {
            return $this->with('status', fn (HasOne $query) => $query->where('user_id', '=', $userId));
        }
    }

    /**
     * Filter by a user ID.
     */
    public function user(?int $id = null): self
    {
        return $this->when($id, function (Builder $query) use ($id) {
            $query->whereNull('user_id');
            $query->orWhere('user_id', '=', $id);
        });
    }

    /**
     * Filter by an IDs.
     */
    public function ids(array $ids): self
    {
        return $this->when($ids, fn (Builder $query) => $query->whereIn('id', $ids));
    }
}
