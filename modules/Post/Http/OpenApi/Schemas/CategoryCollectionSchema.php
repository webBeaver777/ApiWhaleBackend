<?php

declare(strict_types=1);

namespace Modules\Post\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class CategoryCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('Category');
    }
}
