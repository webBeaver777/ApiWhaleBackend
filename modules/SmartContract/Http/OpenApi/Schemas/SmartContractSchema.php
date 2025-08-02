<?php

declare(strict_types=1);

namespace Modules\SmartContract\Http\OpenApi\Schemas;

use Modules\OpenApi\Classes\Properties\Datetime;
use Modules\OpenApi\Classes\Properties\Id;
use Modules\OpenApi\Classes\Properties\Str;
use Modules\OpenApi\Classes\Schemas\Obj as ObjSchema;

#[\Attribute]
class SmartContractSchema extends ObjSchema
{
    public function __construct()
    {
        parent::__construct('SmartContract', [
            new Id,
            new Str('contract_code'),
            new Str('title'),
            new Str('label'),
            new Datetime('created_at'),
        ]);
    }
}
