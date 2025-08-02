<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\OpenApi\Schemas\UserSchema;
use Modules\User\Models\User;

/**
 * @property User $resource
 */
#[UserSchema]
class UserResource extends JsonResource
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
            'name' => $this->resource->name,
            // 'email' => $this->resource->email,
            'account' => $this->resource->account,
            // 'classic' => $this->resource->classic,
            'avatar' => $this->resource->avatar,
            'nickname' => $this->resource->nickname,
            'created_at' => $this->resource->created_at,
        ];
    }
}
