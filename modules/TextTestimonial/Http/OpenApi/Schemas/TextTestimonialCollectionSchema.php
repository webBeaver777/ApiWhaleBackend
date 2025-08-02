<?php

declare(strict_types=1);

namespace Modules\TextTestimonial\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class TextTestimonialCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'TextTestimonialCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Str('rating'),
                        new Str('reviews'),
                        new Obj('author', [
                            new Id,
                            new Str('ratingCount'),
                            new Str('text'),
                            new Datetime('created_at'),
                            new Obj('author', [
                                new Id,
                                new Str('name'),
                                new Str('account'),
                                new Str('avatar'),
                                new Datetime('created_at'),
                            ]),
                        ]),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
