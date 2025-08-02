<?php

declare(strict_types=1);

namespace Modules\Notification\Http\Resources;

use Modules\Core\Http\Resources\JsonResourceCollection;
use Modules\Notification\Http\OpenApi\Schemas\NotificationCollectionSchema;

#[NotificationCollectionSchema]
class NotificationResourceCollection extends JsonResourceCollection
{
    //    public static function paginationInformation($request, $paginated, $default)
    //    {
    //        unset($default['links'], $default['meta']);
    //
    //        $default['prev_cursor'] = $paginated['prev_cursor'];
    //        $default['next_cursor'] = $paginated['next_cursor'];
    //
    //        return $default;
    //    }
}
