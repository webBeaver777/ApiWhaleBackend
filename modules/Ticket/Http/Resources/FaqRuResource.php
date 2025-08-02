<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqRuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'title' => $this->category_ru,
            'category' => FaqRuFromCategoryResource::collection($this->faqs()->get()),
        ];
    }
}
