<?php

declare(strict_types=1);

namespace Modules\TextTestimonial\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class TextTestimonialStoreCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'TextTestimonialStoreCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Id,
                        new Str('ratingCount'),
                        new Str('text'),
                        new Datetime('created_at'),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
