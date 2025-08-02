<?php

declare(strict_types=1);

namespace Modules\Faq\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Faq\Models\FaqSection;
use Modules\Faq\Services\FaqService;

class FaqSectionResource extends JsonResource
{
    /**
     * @property FaqSection $resource
     */
    public function toArray(Request $request): array
    {
        $faqService = new FaqService();

        // Получаем все переводы
        $translations = $faqService->formatTranslations(
            $this->translations,
            ['section']
        );

        // Удаляем английский перевод из translations, так как он будет на верхнем уровне
        unset($translations['en']);

        return [
            'id' => $this->id,
            'section' => $this->getSection('en'), // Английская версия на верхнем уровне
            'translations' => $translations,       // Остальные переводы
            'items' => FaqItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
