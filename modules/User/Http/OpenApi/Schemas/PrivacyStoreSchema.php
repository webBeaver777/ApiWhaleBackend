<?php

declare(strict_types=1);

namespace Modules\User\Http\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class PrivacyStoreSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'PrivacyStore',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new OA\Property(
                            property: 'tactile',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'nft',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'uniteverse',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'likes',
                            type: 'integer',
                        ),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
