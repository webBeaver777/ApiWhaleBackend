<?php

namespace Modules\Publication\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $publication_id
 * @property int $comment_count
 * @property int $like_count
 * @property int $view_count
 * @property mixed $publication
 */
class PublicationConfig extends Model
{
    use HasFactory;

    protected $table = 'publication_config';

    protected $fillable = [
        'comment_count',
        'like_count',
        'view_count',
    ];

    protected $attributes = [
        'comment_count' => 0,
        'like_count' => 0,
        'view_count' => 0,
    ];

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}
