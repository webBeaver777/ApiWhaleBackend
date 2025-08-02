<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\OpenApi\Schemas\PrivacyShowSchema;
use Modules\User\Models\UserSetting;

/**
 * @property UserSetting $resource
 */
#[PrivacyShowSchema]
class PrivacyShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $options = [
            [
                'value' => 0,
                'label' => 'All users',
            ],
            [
                'value' => 1,
                'label' => 'My followers',
            ],
            [
                'value' => 2,
                'label' => 'Only me',
            ],
        ];

        return [
            [
                'title' => 'Tactile GameAf',
                'name' => 'tactile',
                'selected' => $this->whenNotNull($this->resource->privacy['tactile'] ?? 0),
                'options' => $options,
            ],
            [
                'title' => 'Royalty',
                'name' => 'nft',
                'selected' => $this->whenNotNull($this->resource->privacy['nft'] ?? 0),
                'options' => $options,
            ],
            [
                'title' => 'Uniteverse',
                'name' => 'uniteverse',
                'selected' => $this->whenNotNull($this->resource->privacy['uniteverse'] ?? 0),
                'options' => $options,
            ],
            [
                'title' => 'My likes',
                'name' => 'likes',
                'selected' => $this->whenNotNull($this->resource->privacy['likes'] ?? 0),
                'options' => $options,
            ],
        ];
    }
}
