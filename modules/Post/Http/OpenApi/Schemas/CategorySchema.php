<?php

declare(strict_types=1);

namespace Modules\Post\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class CategorySchema extends ObjSchema
{
    public function __construct()
    {
        $languages = ['en', 'ru'];

        parent::__construct('Category', [
            new Id,
        ]);
    }
}
