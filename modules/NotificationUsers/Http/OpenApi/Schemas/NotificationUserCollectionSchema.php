<?php

declare(strict_types=1);

namespace Modules\NotificationUsers\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class NotificationUserCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('NotificationUser');
    }
}
