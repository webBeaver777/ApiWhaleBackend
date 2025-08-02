<?php

namespace Modules\Post\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostLike extends Model
{
    use HasFactory;

    public $timestamps = false;

    public $fillable = [
        'user_id',
        'post_id',
    ];

    /**
     * Returns a post relation.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
