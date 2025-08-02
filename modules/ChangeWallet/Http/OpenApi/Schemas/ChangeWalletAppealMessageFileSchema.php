<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class ChangeWalletAppealMessageFileSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('ChangeWalletAppealMessageFile', [
            new Id,
            new Str('file'),
        ]);
    }
}
