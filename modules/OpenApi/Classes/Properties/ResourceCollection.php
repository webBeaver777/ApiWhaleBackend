<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class ResourceCollection extends OA\Property
{
    public function __construct(string $name, string $resource)
    {
        parent::__construct(
            property: $name,
            type: 'array',
            items: new OA\Items(ref: "#/components/schemas/$resource"),
        );
    }
}
