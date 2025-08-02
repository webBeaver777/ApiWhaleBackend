<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class Limit extends OA\QueryParameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'limit',
            schema: new OA\Schema(type: 'integer', maximum: 100, minimum: 1),
        );
    }
}
