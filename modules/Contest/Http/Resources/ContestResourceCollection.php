<?php

namespace Modules\Contest\Http\Resources;

use Illuminate\Http\Request;
use Modules\Contest\Models\Contest;
use Modules\Core\Http\Resources\JsonResource;
use Modules\Translation\Http\Resources\TranslationResourceCollection;

class ContestResourceCollection extends JsonResource
{
    /** @var Contest */
    public $resource;

    /**
     * @OA\Schema(
     *     schema="ContestResourceCollection",
     *     title="Contest Resource Collection",
     *     description="Collection of Contest resources.",
     *
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(
     *         property="title",
     *         type="object",
     *         description="Collection of translations for the 'title' field.",
     *         @OA\Property(property="en", type="string", example="Title in English")
     *     ),
     *     @OA\Property(
     *         property="content",
     *         type="object",
     *         description="Collection of translations for the 'content' field.",
     *         @OA\Property(property="en", type="string", example="<p>Content in English</p>")
     *     ),
     * )
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->getStatus(),
            'img' => [
                'en' => $this->resource->getContentByLanguage('en')?->img,
                'ru' => $this->resource->getContentByLanguage('ru')?->img,
            ],
            'title' => TranslationResourceCollection::make($this->whenLoaded('title')),
            'content' => TranslationResourceCollection::make($this->whenLoaded('content')),
            'desc' => TranslationResourceCollection::make($this->whenLoaded('desc')),
            'winner' => $this->resource->getWinner(),
            'date_of' => $this->resource->date_of,
            'date_to' => $this->resource->date_to,
        ];
    }
}
