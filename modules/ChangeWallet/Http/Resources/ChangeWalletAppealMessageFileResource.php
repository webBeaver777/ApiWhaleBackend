<?php

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ChangeWallet\Http\OpenApi\Schemas\ChangeWalletAppealMessageFileSchema;
use Modules\ChangeWallet\Models\ChangeWalletAppealMessageFile;

/**
 * @property ChangeWalletAppealMessageFile $resource
 */
#[ChangeWalletAppealMessageFileSchema]
class ChangeWalletAppealMessageFileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'file' => config('filesystems.disks.do.url').'/'.$this->resource->file,
        ];
    }
}
