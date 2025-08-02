<?php

declare(strict_types=1);

namespace Modules\Publication\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class PublicationCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('Publication');
    }
}
