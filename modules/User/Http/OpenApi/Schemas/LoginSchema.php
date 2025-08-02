<?php

declare(strict_types=1);

namespace Modules\User\Http\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[\Attribute]
class LoginSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'Login',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new OA\Property(
                            property: 'remember_token',
                            type: 'string',
                        ),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
