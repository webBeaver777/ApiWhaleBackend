<?php

declare(strict_types=1);

namespace Modules\User\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class UserAvatarSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('UserAvatar', [
            new Str('path'),
            new Str('url'),
        ]);
    }
}
