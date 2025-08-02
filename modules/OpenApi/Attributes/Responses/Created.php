<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Responses;

use OpenApi\Attributes as OA;

#[\Attribute]
class Created extends OA\Response
{
    public function __construct(string $resource)
    {
        if (str_ends_with($resource, 'Collection')) {
            $content = new OA\JsonContent(ref: "#/components/schemas/$resource");
        } else {
            $content = new OA\JsonContent(properties: [
                new OA\Property(property: 'data', ref: "#/components/schemas/$resource"),
            ], type: 'object');
        }

        parent::__construct(response: 201, description: 'Created', content: $content);
    }
}
