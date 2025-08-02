<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Schemas;

use OpenApi\Attributes as OA;

class Obj extends OA\Schema
{
    public function __construct(string $name, array $properties)
    {
        parent::__construct(schema: $name, properties: $properties, type: 'object');
    }
}
