<?php

namespace Modules\Post\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Post\Database\Factories\PostAnswerCommentFactory;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $post_comment_id
 * @property string $content
 * @property string $created_at
 * @property string $updated_at
 * @property PostComment $comment
 * @property User $user
 */
class PostAnswerComment extends Model
{
    use HasFactory;

    protected $table = 'post_answer_comments';

    protected $guarded = false;

    protected static function newFactory()
    {
        return PostAnswerCommentFactory::new();
    }

    public function comment(): BelongsTo
    {
        return $this->belongsTo(PostComment::class, 'post_comment_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
