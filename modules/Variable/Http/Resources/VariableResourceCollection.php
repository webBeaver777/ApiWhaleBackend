<?php

declare(strict_types=1);

namespace Modules\Variable\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Modules\Variable\OpenApi\Schemas\VariableCollectionSchema;

/**
 * @property Collection<VariableResource> $resource
 */
#[VariableCollectionSchema]
class VariableResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $variables = [];

        foreach ($this->resource as $variable) {
            $slug = Str::slug($variable->resource->key);
            $variables[$slug] = $variable;
        }

        return $variables;
    }
}
