<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class SubscribeCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('Subscribe');
    }
}
