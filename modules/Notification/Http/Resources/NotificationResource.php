<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Notification\Http\OpenApi\Schemas\NotificationSchema;
use Modules\Notification\Models\Notification;
use Modules\Translation\Http\Resources\TranslationResourceCollection;
use Modules\User\Http\Resources\UserResource;

/**
 * @property Notification $resource
 */
#[NotificationSchema]
class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = isset($this->resource->user_id)
            ? UserResource::make($this->whenLoaded('user'))
            : $this->resource->payload;

        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->user_id,
            'title' => TranslationResourceCollection::make($this->whenLoaded('title')),
            'content' => TranslationResourceCollection::make($this->whenLoaded('content')),
            'type' => $this->resource->type,
            'status' => NotificationStatusResource::make($this->whenLoaded('status')),
            'payload' => $this->whenNotNull($payload),
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
