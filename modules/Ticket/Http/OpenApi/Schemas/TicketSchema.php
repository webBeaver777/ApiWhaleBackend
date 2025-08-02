<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Email;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Resource;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class TicketSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('Ticket', [
            new Id,
            new Id('topic'),
            new Resource('topic', 'TicketTopic'),
            new Str('custom_topic'),
            new Id('status'),
            new Resource('status', 'TicketStatus'),
            new Id('admin'),
            new Resource('admin', 'User'),
            new Id('author'),
            new Resource('author', 'User'),
            new Email,
            new Datetime('incident_date'),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
