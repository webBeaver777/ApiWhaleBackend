<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Boolean;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Integer;
use Modules\OpenApi\Classes\Properties\Resource;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class TicketListSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('TicketList', [
            new Id,
            new Id('topic'),
            new Resource('topic', 'TicketTopic'),
            new Str('custom_topic'),
            new Id('status'),
            new Resource('status', 'TicketStatus'),
            new Boolean('allow_feedback'),
            new Integer('unread_count'),
            new Datetime('incident_date'),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
