<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class Str extends OA\QueryParameter
{
    public function __construct(string $name)
    {
        parent::__construct(
            name: $name,
            schema: new OA\Schema(type: 'string'),
            allowEmptyValue: true,
        );
    }
}
