<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Datetime extends OA\Property
{
    public function __construct(string $name)
    {
        parent::__construct(property: $name, type: 'datetime');
    }
}
