<?php

namespace Modules\ForceCoin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\ForceCoin\Database\Factories\RoadmapFactory;
use Modules\Translation\Models\Translation;

class Roadmap extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_roadmap';

    public $fillable = [
        'id',
        'name',
        'progress',
        'color',
        'quarterly_date',
        'sort_id',
        'items',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'forcecoin_roadmap');
    }

    protected static function newFactory()
    {
        return RoadmapFactory::new();
    }
}
