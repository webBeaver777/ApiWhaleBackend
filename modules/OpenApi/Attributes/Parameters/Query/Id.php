<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class Id extends OA\QueryParameter
{
    public function __construct(string $name, bool $required = true)
    {
        parent::__construct(name: $name, required: $required, schema: new OA\Schema(type: 'integer'));
    }
}
