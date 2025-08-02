<?php

declare(strict_types=1);

namespace Modules\Notification\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Modules\Notification\Http\RequestQueries\NotificationRequestQuery;
use Modules\Notification\Models\Notification;

class NotificationRepository
{
    /**
     * Returns all notifications.
     */
    public function getAll($type = null): LengthAwarePaginator
    {

        if ($type && $type !== 'All') {
            return Notification::query()
                ->where(function ($query) {
                    $query->whereNull('event')
                        ->orWhereHas('status', function ($query) {
                            $query->where('user_id', auth()->id());
                        });
                })
                ->where('is_visible', true)
                ->where('type', $type)
                ->orderByDesc('id')
                ->paginate(12);
        }

        return Notification::query()
            ->whereNull('event')
            ->where('is_visible', true)
            ->orWhereHas('status', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderByDesc('id')
            ->paginate(12);

        //        return Notification::query()
        //            ->whereNull('event')
        //            ->orWhereHas('status', function ($query) {
        //                $query->where('user_id', auth()->id());
        //            })
        //            ->orderByDesc('id')
        //            ->where('type', $type)
        //            ->cursorPaginate(12);
    }

    /**
     * Returns all notifications by IDs.
     */
    public function getByIds(array $ids): Collection
    {
        return Notification::query()
            ->ids($ids)
            ->get();
    }

    public function getLatest(NotificationRequestQuery $query): Notification
    {
        /** @var Notification $notification */
        $notification = Notification::query()
            ->withStatuses($query->userId)
            ->user($query->userId)
            ->orderByDesc('id')
            ->latest();

        return $notification;
    }
}
