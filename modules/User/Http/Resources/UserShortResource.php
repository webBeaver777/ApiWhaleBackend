<?php

namespace Modules\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserShortResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="UserShortResource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         format="int64"
     *     ),
     *     @OA\Property(
     *         property="account",
     *         type="string"
     *     ),
     *     @OA\Property(
     *         property="name",
     *         type="string"
     *     ),
     *     @OA\Property(
     *         property="email",
     *         type="string",
     *         format="email"
     *     ),
     *     @OA\Property(
     *         property="avatar",
     *         type="string"
     *     ),
     * )
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'account' => $this->account,
            'name' => $this->name,
            'avatar' => $this->avatar ? env('DO_SPACES_URL').'/'.$this->avatar : env('DO_SPACES_URL').'/'.'images/avatar.jpg',
        ];
    }
}
