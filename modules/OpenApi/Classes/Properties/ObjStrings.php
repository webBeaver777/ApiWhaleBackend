<?php

declare(strict_types=1);

namespace Modules\OpenApi\Classes\Properties;

use OpenApi\Attributes as OA;

class ObjStrings extends OA\Property
{
    public function __construct(string $name, array $values)
    {
        foreach ($values as $value) {
            $properties[] = new Str($value);
        }

        parent::__construct(
            property: $name,
            properties: $properties ?? [],
            type: 'object'
        );
    }
}
