<?php

declare(strict_types=1);

namespace Modules\Subscribe\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Integer;
use Modules\OpenApi\Classes\Properties\Obj;

#[\Attribute]
class FollowSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('Follow', [
            new Obj('data', [
                new Integer('count'),
            ]),
        ]);
    }
}
