<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Path;

use Modules\OpenApi\Classes\Schemas\Integer;
use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class Id extends OA\PathParameter
{
    public function __construct(string $name = 'id')
    {
        parent::__construct(
            name: $name,
            required: true,
            schema: new Integer,
        );
    }
}
