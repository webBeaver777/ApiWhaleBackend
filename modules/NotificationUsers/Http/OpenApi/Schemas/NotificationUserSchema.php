<?php

namespace Modules\NotificationUsers\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class NotificationUserSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('NotificationUser', [
            new Id,
            new Str('title'),
            new Str('alias'),
            new Str('type'),
        ]);
    }
}
