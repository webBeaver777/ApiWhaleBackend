<?php

declare(strict_types=1);

namespace Modules\Search\Http\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class UserSearchCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'UserSearchCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new OA\Property(
                            property: 'total',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'users',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/User'),
                        ),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
