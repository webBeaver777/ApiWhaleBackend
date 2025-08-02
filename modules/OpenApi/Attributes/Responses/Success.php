<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Responses;

use OpenApi\Attributes as OA;

#[\Attribute]
class Success extends OA\Response
{
    public function __construct(?string $resource = null)
    {
        if (is_string($resource)) {
            $resource = new OA\JsonContent(ref: "#/components/schemas/$resource");
        }

        parent::__construct(response: 200, description: 'Success', content: $resource);
    }
}
