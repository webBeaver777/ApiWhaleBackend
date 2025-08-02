<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Str extends OA\Property
{
    public function __construct(string $name, ?bool $nullable = null)
    {
        parent::__construct(property: $name, type: 'string', nullable: $nullable);
    }
}
