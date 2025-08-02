<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class Resource extends OA\Schema
{
    public function __construct(string $name, array $properties)
    {
        parent::__construct(schema: $name, properties: $properties, type: 'object');
    }
}
