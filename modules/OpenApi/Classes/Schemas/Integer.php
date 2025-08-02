<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Schemas;

use OpenApi\Attributes as OA;

class Integer extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(type: 'integer');
    }
}
