<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class PerPage extends OA\QueryParameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'per_page',
            schema: new OA\Schema(type: 'integer', maximum: 10, minimum: 1),
        );
    }
}
