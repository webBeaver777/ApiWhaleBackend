<?php

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

#[ChangeWalletAppealMessageFileCollectionSchema]
class ChangeWalletAppealMessageFileResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
