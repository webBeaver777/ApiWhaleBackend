<?php

declare(strict_types=1);

namespace Modules\Post\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\ObjStrings;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class PostSchema extends ObjSchema
{
    public function __construct()
    {
        $languages = ['en', 'ru'];

        parent::__construct('Post', [
            new Id,
            new ObjStrings('title', $languages),
            new ObjStrings('content', $languages),
            new ObjStrings('image', $languages),
            new ObjStrings('short_content', $languages),
            new Obj('category', [
                new Id,
                new ObjStrings('title', $languages),
            ]),
            new Datetime('created_at'),
        ]);
    }
}
