<?php

declare(strict_types=1);

namespace Modules\OpenApi\Attributes\Responses;

use OpenApi\Attributes as OA;

#[\Attribute]
class NotContent extends OA\Response
{
    public function __construct()
    {
        parent::__construct(response: 204, description: 'Not content');
    }
}
