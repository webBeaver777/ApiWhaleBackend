<?php

declare(strict_types=1);

namespace Modules\Faq\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Faq\Models\FaqItem;
use Modules\Faq\Services\FaqService;

/**
 * @property FaqItem $resource
 */
class FaqItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $faqService = new FaqService();

        return [
            'id' => $this->id,
            'translations' => $faqService->formatTranslations(
                $this->translations,
                ['question', 'answer']
            )
        ];
    }
}
