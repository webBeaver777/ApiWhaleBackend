<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Path;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class Name extends OA\PathParameter
{
    public function __construct(string $name = 'name')
    {
        parent::__construct(
            name: $name,
            required: true,
            allowEmptyValue: false,
        );
    }
}
