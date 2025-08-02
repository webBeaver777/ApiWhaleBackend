<?php

declare(strict_types=1);

namespace Modules\Variable\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Variable\Models\Variable;
use Modules\Variable\OpenApi\Schemas\VariableSchema;

/**
 * @property Variable $resource
 */
#[VariableSchema]
class VariableResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->resource->key,
            'value' => $this->resource->value,
        ];
    }
}
