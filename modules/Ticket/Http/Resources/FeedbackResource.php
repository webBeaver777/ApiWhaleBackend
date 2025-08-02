<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="FeedbackResource",
     *
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="feedback", type="string"),
     *     @OA\Property(property="allow_feedback", type="bool", example=false),
     *     @OA\Property(property="rank", type="integer", example=4),
     * )
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'feedback' => $this->feedback,
            'allow_feedback' => $this->allow_feedback,
            'rank' => $this->rank,
        ];
    }
}
