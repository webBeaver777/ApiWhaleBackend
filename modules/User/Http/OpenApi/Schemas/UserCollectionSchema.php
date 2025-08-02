<?php

declare(strict_types=1);

namespace Modules\User\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class UserCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('User');
    }
}
