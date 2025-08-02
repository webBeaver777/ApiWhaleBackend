<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Modules\Core\Http\Resources\JsonResource;
use Modules\User\Http\OpenApi\Schemas\LoginSchema;

/**
 * @property string|null $resource
 */
#[LoginSchema]
class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'remember_token' => $this->resource,
        ];
    }
}
