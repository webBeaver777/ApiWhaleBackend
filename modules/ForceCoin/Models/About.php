<?php

namespace Modules\ForceCoin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\ForceCoin\Database\Factories\AboutFactory;
use Modules\Translation\Models\Translation;

class About extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_about';

    public $fillable = [
        'id',
        'content',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class, 'translatable_id', 'id')
            ->where('translatable_type', 'forcecoin_about');
    }

    protected static function newFactory()
    {
        return AboutFactory::new();
    }
}
