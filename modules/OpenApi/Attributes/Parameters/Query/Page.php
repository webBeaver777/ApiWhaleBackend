<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use OpenApi\Attributes as OA;

#[\Attribute]
class Page extends OA\QueryParameter
{
    public function __construct()
    {
        parent::__construct(
            name: 'page',
            schema: new OA\Schema(type: 'integer', minimum: 1),
        );
    }
}
