<?php

namespace Modules\Faq\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Modules\Translation\Models\Translation;

class FaqItem extends Model
{
    protected $table = 'faq_items';

    protected $fillable = [
        'section_id',
        'sort_order',
    ];

    public function getMorphClass(): string
    {
        return 'faq_item';
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(FaqSection::class, 'section_id');
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable')
            ->whereIn('field', ['question', 'answer']);
    }
}
