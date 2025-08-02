<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class Boolean extends OA\QueryParameter
{
    public function __construct(string $name, bool $required = false)
    {
        parent::__construct(name: $name, required: $required, schema: new OA\Schema(type: 'boolean'));
    }
}
