<?php

namespace Modules\Faq\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Translation\Models\Translation;

class FaqSection extends Model
{
    protected $table = 'faq_sections';

    public function getMorphClass(): string
    {
        return 'faq_section';
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable')
            ->where('field', 'section');
    }

    public function items(): HasMany
    {
        return $this->hasMany(FaqItem::class, 'section_id')
            ->orderBy('sort_order');
    }

    // Вспомогательный метод для получения названия секции на конкретном языке
    public function getSection(string $language): ?string
    {
        return $this->translations()
            ->where('language', $language)
            ->value('text');
    }
}
