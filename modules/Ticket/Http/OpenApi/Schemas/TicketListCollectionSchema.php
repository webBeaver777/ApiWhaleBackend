<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Integer;
use OpenApi\Attributes as OA;

#[\Attribute]
class TicketListCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'TicketListCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Integer('page'),
                        new Integer('total'),
                        new OA\Property(
                            property: 'list',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/TicketList'),
                        ),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
        // parent::__construct('TicketList');
    }
}
