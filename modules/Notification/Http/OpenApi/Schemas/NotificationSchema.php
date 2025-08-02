<?php

declare(strict_types=1);

namespace Modules\Notification\Http\OpenApi\Schemas;

use Modules\Notification\Enums\NotificationType;
use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Enum;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Resource;
use Modules\OpenApi\Classes\Properties\ResourceCollection;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class NotificationSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('Notification', [
            new Id,
            new Id('user', true),
            new Str('title'),
            new Str('content'),
            new Enum('type', NotificationType::class),
            new Resource('status', 'NotificationStatus'),
            new ResourceCollection('statuses', 'NotificationStatus', false),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
