<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class ChangeWalletAppealSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('ChangeWalletAppeal', [
            new Id,
            new Id('wallet_id'),
            new Str('status'),
            new Str('description'),
            new Datetime('created_at'),
        ]);
    }
}
