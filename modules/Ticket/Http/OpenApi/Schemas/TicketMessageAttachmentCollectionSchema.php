<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class TicketMessageAttachmentCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('TicketMessageAttachment');
    }
}
