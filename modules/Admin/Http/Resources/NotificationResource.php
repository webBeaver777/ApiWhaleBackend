<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\MissingValue;
use Modules\Notification\Models\Notification;
use Modules\Translation\Http\Resources\TranslationResourceCollection;

/**
 * @property Notification $resource
 */
class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lazyTitle = $this->whenLoaded('title');
        $lazyContent = $this->whenLoaded('content');

        $titleObject = TranslationResourceCollection::make(
            ! $lazyTitle instanceof MissingValue
            ? $lazyTitle
            : $this->title
        );

        $contentObject = TranslationResourceCollection::make(
            ! $lazyContent instanceof MissingValue
            ? $lazyContent
            : $this->content
        );

        return [
            'id' => $this->resource->id,
            'type' => $this->resource->type,
            'title' => [
                'en' => $titleObject->resource->filter(fn ($item) => $item->language == 'en')->first()?->text,
                'ru' => $titleObject->resource->filter(fn ($item) => $item->language == 'ru')->first()?->text,
            ],
            'content' => [
                'en' => $contentObject->resource->filter(fn ($item) => $item->language == 'en')->first()?->text,
                'ru' => $contentObject->resource->filter(fn ($item) => $item->language == 'ru')->first()?->text,
            ],
        ];
    }
}
