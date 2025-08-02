<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\Resource as ResourceSchema;
use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Resource;
use Modules\OpenApi\Classes\Properties\ResourceCollection;
use Modules\OpenApi\Classes\Properties\Str;

#[\Attribute]
class ChangeWalletAppealMessageSchema extends ResourceSchema
{
    public function __construct()
    {
        parent::__construct('ChangeWalletAppealMessage', [
            new Id,
            new Id('author'),
            new Resource('author', 'User'),
            new ResourceCollection('files', 'ChangeWalletAppealMessageFile'),
            new Str('message'),
            new Datetime('created_at'),
            new Datetime('updated_at'),
        ]);
    }
}
