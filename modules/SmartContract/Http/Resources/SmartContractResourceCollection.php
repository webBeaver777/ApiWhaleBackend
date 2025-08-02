<?php

namespace Modules\SmartContract\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\SmartContract\Http\OpenApi\Schemas\SmartContractCollectionSchema;

#[SmartContractCollectionSchema]
class SmartContractResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
