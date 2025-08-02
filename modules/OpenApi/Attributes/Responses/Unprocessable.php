<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Responses;

use OpenApi\Attributes as OA;

#[\Attribute]
class Unprocessable extends OA\Response
{
    public function __construct()
    {
        parent::__construct(response: 422, description: 'Unprocessable Content');
    }
}
