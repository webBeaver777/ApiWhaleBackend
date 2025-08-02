<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MaxTickedReached extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="MaxTickedReached",
     *
     *     @OA\Property(property="error", type="string", example="Max ticket reached: 3")
     * )
     */
    public function toArray($request)
    {
        return [
            'error' => 'Max ticket reached: 3',
        ];
    }
}
