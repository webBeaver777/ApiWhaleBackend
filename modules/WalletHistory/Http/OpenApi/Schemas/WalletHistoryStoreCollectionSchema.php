<?php

declare(strict_types=1);

namespace Modules\WalletHistory\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Integer;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class WalletHistoryStoreCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'WalletHistoryStoreCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Id,
                        new Str('title'),
                        new Integer('amount'),
                        new Str('amount_type'),
                        new Str('status'),
                        new Str('type'),
                        new Datetime('created_at'),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
