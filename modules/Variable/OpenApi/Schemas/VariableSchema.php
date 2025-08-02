<?php

declare(strict_types=1);

namespace Modules\Variable\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class VariableSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'Variable',
            required: [
                'key',
                'value',
            ],
            properties: [
                new OA\Property(
                    property: 'key',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'value',
                    type: 'string'
                ),
            ],
            type: 'object',
        );
    }
}
