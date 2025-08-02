<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Resources;

use Modules\Core\Http\Resources\JsonResourceCollection;
use Modules\Notification\Http\OpenApi\Schemas\NotificationStatusCollectionSchema;

#[NotificationStatusCollectionSchema]
class NotificationStatusResourceCollection extends JsonResourceCollection
{
    //
}
