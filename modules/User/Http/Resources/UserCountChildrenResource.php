<?php

namespace Modules\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class UserCountChildrenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="UserCountChildrenResource",
     *     type="object",
     *
     *     @OA\Property(
     *         property="account",
     *         type="string",
     *         example="user123"
     *     ),
     *     @OA\Property(
     *         property="count",
     *         type="integer",
     *         example="5"
     *     )
     * )
     */
    public function toArray($request)
    {
        return [
            'account' => $this->account,
            'count' => Collection::make($this->countOfChildren($this->childrenUsers))->sum(),
        ];
    }
}
