<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class ResourceCollection extends OA\Schema
{
    public function __construct(string $resource)
    {
        parent::__construct(
            schema: "{$resource}Collection",
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'array',
                    items: new OA\Items(ref: "#/components/schemas/$resource"),
                ),
            ],
            type: 'object',
        );
    }
}
