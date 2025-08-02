<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Resources;

use Illuminate\Http\Request;
use Modules\Core\Http\Resources\JsonResource;
use Modules\Notification\Http\OpenApi\Schemas\NotificationStatusSchema;
use Modules\Notification\Models\NotificationStatus;

/**
 * @property NotificationStatus $resource
 */
#[NotificationStatusSchema]
class NotificationStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'notification_id' => $this->resource->notification_id,
            'user_id' => $this->resource->user_id,
            'is_read' => ! is_null($this->resource->read_at),
            'read_at' => $this->resource->read_at,
        ];
    }
}
