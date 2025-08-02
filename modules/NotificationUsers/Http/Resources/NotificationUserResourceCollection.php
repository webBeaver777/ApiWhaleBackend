<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\NotificationUsers\Http\OpenApi\Schemas\NotificationUserCollectionSchema;

#[NotificationUserCollectionSchema]
class NotificationUserResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
