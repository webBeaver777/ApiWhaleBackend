<?php

declare(strict_types=1);

namespace Modules\Post\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Boolean;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use OpenApi\Attributes as OA;

#[\Attribute]
class PostCommentCollectionSchema extends OA\Schema
{
    public function __construct()
    {
        parent::__construct(
            schema: 'PostCommentCollection',
            properties: [
                new OA\Property(
                    properties: [
                        new Id,
                        new Str('content'),
                        new Obj('author', [
                            new Id,
                            new Str('name'),
                            new Str('account'),
                            new Str('avatar'),
                            new Str('nickname'),
                        ]),
                        new Datetime('created_at'),
                        new Boolean('more_replies'),
                        new Obj('child_comments', []),
                    ],
                    type: 'object',
                ),
            ],
            type: 'object',
        );
    }
}
