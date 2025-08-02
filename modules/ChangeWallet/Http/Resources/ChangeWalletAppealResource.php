<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ChangeWallet\Http\OpenApi\Schemas\ChangeWalletAppealSchema;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

/**
 * @property ChangeWalletAppeal $resource
 */
#[ChangeWalletAppealSchema]
class ChangeWalletAppealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'wallet_id' => $this->resource->wallet_id,
            'status' => $this->resource->status,
            'description' => $this->resource->description,
            'created_at' => $this->resource->created_at,
        ];
    }
}
