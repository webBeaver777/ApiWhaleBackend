<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class TicketMessageAttachmentSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('TicketMessageAttachment', [
            new Id,
            new Str('file'),
        ]);
    }
}
