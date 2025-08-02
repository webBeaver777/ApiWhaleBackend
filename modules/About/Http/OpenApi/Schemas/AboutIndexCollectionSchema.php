<?php

namespace Modules\About\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class AboutIndexCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'AboutIndexCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Id,
                        new Str('name'),
                        new Obj('language', [
                            new Obj('title', [
                                new Str('en'),
                                new Str('ru'),
                            ]),
                            new Obj('content', [
                                new Str('en'),
                                new Str('ru'),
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
