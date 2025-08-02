<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'account' => $this->account,
            // 'classic' => $this->classic,
            'avatar' => $this->avatar ? env('DO_SPACES_URL').'/'.$this->avatar : env('DO_SPACES_URL').'/'.'images/avatar.jpg',
        ];
    }
}
