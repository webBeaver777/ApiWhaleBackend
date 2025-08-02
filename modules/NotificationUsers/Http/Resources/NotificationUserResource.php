<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\NotificationUsers\Http\OpenApi\Schemas\NotificationUserSchema;

#[NotificationUserSchema]
class NotificationUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'alias' => $this->resource['alias'],
            'type' => $this->resource['type'],
            'title' => $this->resource['title'],
            'provider' => 'mail' | 'app',
            'active' => true | false,
        ];
    }
}
