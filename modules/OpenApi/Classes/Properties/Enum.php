<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use Exception;
use OpenApi\Attributes as OA;

class Enum extends OA\Property
{
    public function __construct(string $name, string $enum)
    {
        if (! enum_exists($enum)) {
            throw new Exception('Enum does not exist');
        }

        $examples = [];

        foreach ($enum::cases() as $shape) {
            $examples[] = $shape->value;
        }

        parent::__construct(
            property: $name,
            type: 'string',
            example: implode('|', $examples),
        );
    }
}
