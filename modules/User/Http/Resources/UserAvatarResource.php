<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Modules\Core\Http\Resources\JsonResource;
use Modules\User\Http\OpenApi\Schemas\UserAvatarSchema;

/**
 * @property string|null $resource
 */
#[UserAvatarSchema]
class UserAvatarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $files = config('filesystems.disks.do.url');

        return [
            'url' => $this->resource ? "$files/$this->resource" : null,
        ];
    }
}
