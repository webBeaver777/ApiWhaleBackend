<?php

declare(strict_types=1);

namespace Modules\Ticket\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Ticket\Http\OpenApi\Schemas\TicketTopicSchema;
use Modules\Ticket\Models\TicketTopic;

/**
 * @property TicketTopic $resource
 */
#[TicketTopicSchema]
class TicketTopicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Получаем все переводы
        $translations = [];
        $translationModels = $this->resource->translations()
            ->where('field', 'title')
            ->get();

        // Группируем переводы по языкам
        foreach ($translationModels as $translation) {
            $translations[$translation->language] = [
                'title' => $translation->text
            ];
        }

        // Базовый перевод на английском
        $baseTitle = $translations['en']['title'] ?? '';

        return [
            'id' => $this->resource->id,
            'title' => $baseTitle,
            'translations' => $translations,
            'is_deleted' => $this->resource->is_deleted,
        ];
    }
}
