<?php

declare(strict_types=1);

namespace Modules\Post\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Obj;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class PostAnswerCommentSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('PostAnswerComment', [
            new Id,
            new Str('content'),
            new Id('post_comment_id'),
            new Obj('author', [
                new Id,
                new Str('name'),
                new Str('account'),
                new Str('avatar'),
                new Str('nickname'),
            ]),
            new Datetime('created_at'),
        ]);
    }
}
