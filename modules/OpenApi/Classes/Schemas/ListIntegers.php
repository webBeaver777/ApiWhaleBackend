<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Schemas;

use OpenApi\Attributes as OA;

class ListIntegers extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(type: 'array', items: new OA\Items(type: 'integer'));
    }
}
