<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\ChangeWallet\Http\OpenApi\Schemas\ChangeWalletAppealMessageCollectionSchema;

#[ChangeWalletAppealMessageCollectionSchema]
class ChangeWalletAppealMessageResourceCollection extends ResourceCollection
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
