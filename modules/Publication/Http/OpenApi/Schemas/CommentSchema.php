<?php

declare(strict_types=1);

namespace Modules\Publication\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class CommentSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('Comment', [
            new Id,
            new Id('publication'),
            new Obj('author', [
                new Id,
                new Str('name'),
                new Str('account'),
                new Str('avatar'),
                new Str('nickname'),
            ]),
            new Str('content'),
            new Datetime('created_at'),
        ]);
    }
}
