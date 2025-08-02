<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class ChangeWalletAppealMessageFileCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('ChangeWalletAppealMessageFile');
    }
}
