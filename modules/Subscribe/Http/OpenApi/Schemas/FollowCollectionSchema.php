<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\OpenApi\Schemas;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

#[\Attribute]
class FollowCollectionSchema extends ResourceCollection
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
