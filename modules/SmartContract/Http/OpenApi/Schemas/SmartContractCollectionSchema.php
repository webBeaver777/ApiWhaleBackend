<?php

declare(strict_types=1);

namespace Modules\SmartContract\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class SmartContractCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('SmartContract');
    }
}
