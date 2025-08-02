<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqEnFromCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="FaqEnFromCategoryResource",
     *     type="object",
     *     title="FAQ Question Resource",
     *
     *     @OA\Property(
     *         property="title",
     *         type="string",
     *         description="Question title"
     *     ),
     *     @OA\Property(
     *         property="content",
     *         type="string",
     *         description="Question content"
     *     )
     * )
     */
    public function toArray($request)
    {
        return [
            'title' => $this->title_en,
            'content' => $this->content_en,
        ];
    }
}
