<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Resource;
use Modules\OpenApi\Classes\Properties\ResourceCollection;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class TicketMessageSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('TicketMessage', [
            new Id,
            new Id('author'),
            new Resource('author', 'User'),
            new Str('message'),
            new ResourceCollection('files', 'TicketMessageAttachment'),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
