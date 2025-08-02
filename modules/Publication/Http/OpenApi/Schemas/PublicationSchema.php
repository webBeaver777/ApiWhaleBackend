<?php

declare(strict_types=1);

namespace Modules\Publication\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Integer;
use Modules\OpenApi\Classes\Properties\ObjStrings;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class PublicationSchema extends ObjSchema
{
    public function __construct()
    {
        $languages = ['en'];

        parent::__construct('Publication', [
            new Id,
            new ObjStrings('content', $languages),
            new ObjStrings('image_desktop', $languages),
            new ObjStrings('image_mobile', $languages),
            new Integer('comments'),
            new Datetime('created_at'),
        ]);
    }
}
