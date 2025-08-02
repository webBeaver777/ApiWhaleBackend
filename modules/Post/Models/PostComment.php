<?php

namespace Modules\Post\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Post\Database\Factories\PostCommentFactory;
use Modules\User\Models\User;

class PostComment extends Model
{
    use HasFactory;

    protected $table = 'post_comments';

    protected $guarded = false;

    protected static function newFactory()
    {
        return PostCommentFactory::new();
    }

    public function author(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PostAnswerComment::class, 'post_comment_id', 'id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
