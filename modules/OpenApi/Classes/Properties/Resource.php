<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Resource extends OA\Property
{
    public function __construct(string $name, string $resource)
    {
        parent::__construct(property: $name, ref: "#/components/schemas/$resource");
    }
}
