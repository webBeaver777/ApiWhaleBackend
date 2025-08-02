<?php

namespace Modules\SmartContract\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SmartContract\Http\OpenApi\Schemas\SmartContractSchema;
use Modules\SmartContract\Models\SmartContract;

/**
 * @property SmartContract resource
 */
#[SmartContractSchema]
class SmartContractResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenNotNull($this->resource->id),
            'contract_code' => $this->resource->contract_code,
            'label' => $this->resource->label,
            'title' => $this->resource->title,
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }
}
