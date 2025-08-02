<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Subscribe\Http\OpenApi\Schemas\BlockSchema;

#[BlockSchema]
class BlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'count' => $this->resource,
        ];
    }
}
