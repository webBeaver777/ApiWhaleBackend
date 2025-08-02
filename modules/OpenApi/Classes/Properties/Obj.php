<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Obj extends OA\Property
{
    public function __construct(string $name, array $properties)
    {
        parent::__construct(property: $name, properties: $properties, type: 'object');
    }
}
