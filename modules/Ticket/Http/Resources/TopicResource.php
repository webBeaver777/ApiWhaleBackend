<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TopicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="TopicResource",
     *     type="object",
     *     title="Topic Resource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         description="Topic ID"
     *     ),
     *     @OA\Property(
     *         property="title",
     *         type="string",
     *         description="Topic title"
     *     )
     * )
     */
    public function toArray($request)
    {
        $language = $request->input('lang', 'en');

        // Получаем перевод для запрошенного языка
        $title = $this->resource->translations()
            ->where('field', 'title')
            ->where('language', $language)
            ->value('text');

        // Если перевод не найден, пытаемся получить английский перевод
        if ($title === null && $language !== 'en') {
            $title = $this->resource->translations()
                ->where('field', 'title')
                ->where('language', 'en')
                ->value('text') ?? '';
        }

        return [
            'id' => $this->resource->id,
            'title' => $title,
        ];
    }
}
