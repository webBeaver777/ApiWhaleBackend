<?php

declare(strict_types=1);

namespace Modules\Notification\Http\RequestQueries;

use Illuminate\Http\Request;

class NotificationStatusRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        readonly public ?int $userId = null,
        readonly public ?int $notificationId = null,
        readonly public ?array $notificationIds = null,
        readonly public ?bool $isRead = null,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request, ?int $notificationId = null): self
    {
        return new self(
            userId: $request->input('user_id'),
            notificationId: $notificationId,
            notificationIds: $request->input('notification_ids'),
            isRead: $request->input('is_read'),
        );
    }
}
