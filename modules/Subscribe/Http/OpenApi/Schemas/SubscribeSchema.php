<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class SubscribeSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('Subscribe', [
            new Id,
            new Str('name'),
            new Str('account'),
            new Str('avatar'),
        ]);
    }
}
