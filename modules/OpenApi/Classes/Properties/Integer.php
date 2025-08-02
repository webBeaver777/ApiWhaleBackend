<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Integer extends OA\Property
{
    public function __construct(?string $resource = null, $nullable = false)
    {
        parent::__construct(
            property: $resource,
            type: 'integer',
            nullable: $nullable,
        );
    }
}
