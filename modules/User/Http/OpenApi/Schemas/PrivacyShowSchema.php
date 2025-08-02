<?php

declare(strict_types=1);

namespace Modules\User\Http\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class PrivacyShowSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'PrivacyShow',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
