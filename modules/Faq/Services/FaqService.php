<?php

declare(strict_types=1);

namespace Modules\Faq\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Faq\Models\FaqSection;

class FaqService
{
    /**
     * Get all FAQ sections with items and their translations
     *
     * @return Collection
     */
    public function getAllSections(): Collection
    {
        return FaqSection::query()
            ->with([
                'translations',
                'items' => function ($query) {

                    $query->orderBy('sort_order');
                },
                'items.translations'
            ])
            ->get();
    }

    /**
     * Format translations for an entity that uses the Translation model
     *
     * @param Collection $translations
     * @param array $fields Fields to extract from translations
     * @return array
     */
    public function formatTranslations(Collection $translations, array $fields): array
    {
        $result = [];
        foreach ($translations as $translation) {
            $language = $translation->language;
            $field = $translation->field;
            if (!in_array($field, $fields)) {
                continue;
            }

            if (!isset($result[$language])) {
                $result[$language] = [];
            }

            $result[$language][$field] = $translation->text;
        }

        return $result;
    }
}
