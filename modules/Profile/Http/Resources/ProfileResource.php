<?php

declare(strict_types=1);

namespace Modules\Profile\Http\Resources;

use Illuminate\Http\Request;
use Modules\Core\Http\Resources\JsonResource;

/**
 * @property Profile $resource
 */
#[ProfileSchema]
class ProfileResource extends JsonResource
{
    private $service;

    private $permissions;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->whenNotNull($this->resource->id),
            'avatar' => $this->whenNotNull($this->resource->avatar),
            'cover' => $this->whenNotNull($this->resource->cover),
            'nickname' => $this->whenNotNull($this->resource->nickname),
            'name' => $this->whenNotNull($this->resource->name),
            'account' => $this->whenNotNull($this->resource->account),
            'email' => $this->resource->update_email ? $this->whenNotNull($this->resource->email) : '',
            'social' => [
                'followers' => $this->whenNotNull($this->service?->followersCount($this->resource->id)),
                'following' => $this->whenNotNull($this->service?->followingCount($this->resource->id)),
                'links' => $this->whenNotNull($this->resource->social_links),
            ],
            'privacy' => $this->whenNotNull($this->permissions),
            'bio' => $this->whenNotNull($this->resource->bio),
            'created_at' => $this->whenNotNull($this->resource->created_at),
            'is_editor' => $this->whenNotNull($this->resource->isEditor()),
            'parent_id' => $this->whenNotNull($this->resource->parentUser?->id),
            'parent_name' => $this->whenNotNull($this->resource->parentUser?->name),
            'count_referrals' => $this->whenNotNull($this->resource->referrals->count()),
        ];
    }

    public function injectService($service)
    {
        $this->service = $service;

        return $this;
    }

    public function injectPermissions($permissions)
    {
        $this->permissions = $permissions;

        return $this;
    }
}
