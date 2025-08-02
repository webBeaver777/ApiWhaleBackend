<?php

namespace Modules\Footer\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Translation\Models\Translation;

class Footer extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'footer');
    }

    public function children(): HasMany
    {
        return $this->hasMany($this::class, 'parent_id', 'id');
    }
}
