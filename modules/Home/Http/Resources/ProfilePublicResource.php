<?php

namespace Modules\Home\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilePublicResource extends JsonResource
{
    private $service;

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
            'nickname' => $this->whenNotNull($this->resource->nickname),
            'name' => $this->whenNotNull($this->resource->name),
            'account' => $this->whenNotNull($this->resource->account),
            'social' => [
                'followers' => $this->whenNotNull($this->service?->followersCount($this->resource->id)),
                'following' => $this->whenNotNull($this->service?->followingCount($this->resource->id)),
                'links' => $this->whenNotNull($this->resource->social_links),
            ],
            'bio' => $this->whenNotNull($this->resource->bio),
            'created_at' => $this->whenNotNull($this->resource->created_at),
        ];
    }

    public function injectService($service)
    {
        $this->service = $service;

        return $this;
    }
}
