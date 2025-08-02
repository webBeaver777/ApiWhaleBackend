<?php

declare(strict_types=1);

namespace Modules\Notification\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource;
use Modules\OpenApi\Classes\Properties\Boolean;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;

#[\Attribute]
class NotificationStatusSchema extends Resource
{
    public function __construct()
    {
        parent::__construct('NotificationStatus', [
            new Id,
            new Id('notification'),
            new Id('user'),
            new Boolean('is_read'),
            new Datetime('read_at'),
        ]);
    }
}
