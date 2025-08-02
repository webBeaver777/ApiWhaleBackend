<?php

declare(strict_types=1);

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Translation\Models\Translation;

class TicketTopic extends Model
{
    use HasFactory;

    protected $table = 'topics';

    protected $fillable = [
        'is_deleted'
    ];

    protected $casts = [
        'is_deleted' => 'boolean'
    ];

    public function getMorphClass(): string
    {
        return 'topic';
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function getTitle(string $language): ?string
    {
        return $this->translations()
            ->where('language', $language)
            ->where('field', 'title')
            ->value('text');
    }
}
