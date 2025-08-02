<?php

declare(strict_types=1);

namespace Modules\Variable\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class VariableCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'VariableCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new OA\Property(
                            property: 'slug',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/Variable'),
                        ),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
