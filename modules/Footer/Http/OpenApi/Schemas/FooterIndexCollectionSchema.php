<?php

namespace Modules\Footer\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class FooterIndexCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'FooterIndexCollection',
            properties: [
                new OA\Property(
                    property: 'data',
                    properties: [
                        new Obj('socialNetworks', [
                            new Id,
                            new Str('name'),
                            new Str('link'),
                        ]),
                        new Obj('serviceInfo', [
                            new Id,
                            new Str('name'),
                            new Obj('languages', [
                                new Obj('en', [
                                    new Str('name'),
                                    new Str('link'),
                                ]),
                            ]),
                        ]),
                        new Obj('menu', [
                            new Id,
                            new Str('name'),
                            new Obj('languages', [
                                new Obj('en', [
                                    new Str('name'),
                                    new Str('link'),
                                    new Obj('children', []),
                                ]),
                            ]),
                        ]),
                        new Obj('allRight', [
                            new Id,
                            new Str('name'),
                        ]),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
