<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqEnResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="FaqResource",
     *     type="object",
     *     title="FAQ Resource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         description="Category ID"
     *     ),
     *     @OA\Property(
     *         property="title",
     *         type="string",
     *         description="Category title"
     *     ),
     *     @OA\Property(
     *         property="category",
     *         type="array",
     *
     *         @OA\Items(ref="#/components/schemas/FaqEnFromCategoryResource")
     *     )
     * )
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->category_en,
            'category' => FaqEnFromCategoryResource::collection($this->faqs()->get()),
        ];
    }
}
