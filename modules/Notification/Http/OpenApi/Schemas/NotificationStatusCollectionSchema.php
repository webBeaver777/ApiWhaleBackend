<?php

declare(strict_types=1);

namespace Modules\Notification\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class NotificationStatusCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('NotificationStatus');
    }
}
