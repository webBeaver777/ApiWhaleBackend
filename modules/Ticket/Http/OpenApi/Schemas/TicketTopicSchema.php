<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Boolean;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\ObjStrings;

#[\Attribute]
class TicketTopicSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('TicketTopic', [
            new Id,
            new ObjStrings('title', ['en', 'ru', 'ch']),
            new Boolean('id_deleted'),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
