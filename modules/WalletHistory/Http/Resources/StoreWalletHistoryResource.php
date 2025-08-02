<?php

namespace Modules\WalletHistory\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\WalletHistory\Http\OpenApi\Schemas\WalletHistoryStoreCollectionSchema;

#[WalletHistoryStoreCollectionSchema]
class StoreWalletHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'amount' => $this->amount,
            'amount_type' => $this->amount_type,
            'status' => $this->status,
            'type' => $this->type,
            'created_at' => Carbon::parse($this->created_at)->toDateTimeString(),
        ];
    }
}
