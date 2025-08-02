<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ChangeWallet\Http\OpenApi\Schemas\ChangeWalletAppealMessageSchema;
use Modules\ChangeWallet\Models\ChangeWalletAppealMessage;
use Modules\User\Http\Resources\UserResource;

/**
 * @property ChangeWalletAppealMessage $resource
 */
#[ChangeWalletAppealMessageSchema]
class ChangeWalletAppealMessageResource extends JsonResource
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
            'message' => $this->resource->message,
            'is_read' => $this->resource->is_read,
            'admin_read' => $this->resource->admin_read,
            'files' => ChangeWalletAppealMessageFileResourceCollection::make($this->resource->attachments),
            'author' => UserResource::make($this->resource->user),
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
