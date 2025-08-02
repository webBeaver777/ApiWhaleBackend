<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\ObjStrings;

#[\Attribute]
class TicketStatusSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('TicketStatus', [
            new Id,
            new ObjStrings('title', ['en', 'ru', 'ch']),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
