<?php

declare(strict_types=1);

namespace Modules\Search\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class UserSearchSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('UserSearch', [
            new Id,
            new Str('name'),
            new Str('account'),
            new Str('avatar'),
            new Str('nickname'),
        ]);
    }
}
