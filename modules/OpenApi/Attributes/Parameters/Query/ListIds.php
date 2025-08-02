<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Parameters\Query;

use Modules\OpenApi\Classes\Schemas\ListIntegers;
use OpenApi\Attributes as OA;

#[\Attribute]
class ListIds extends OA\QueryParameter
{
    public function __construct(string $name, bool $required = false)
    {
        parent::__construct(name: "{$name}[]", required: $required, schema: new ListIntegers);
    }
}
