<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class Email extends OA\Property
{
    public function __construct()
    {
        parent::__construct(property: 'email', type: 'string');
    }
}
