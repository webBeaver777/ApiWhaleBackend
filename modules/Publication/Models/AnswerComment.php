<?php

namespace Modules\Publication\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Publication\DTO\CreateAnswerCommentDTO;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property string $content
 * @property int $publication_comment_id
 * @property int $publication_id
 * @property int $user_id
 * @property string $created_at
 */
class AnswerComment extends Model
{
    use HasFactory;

    public $table = 'publication_answer_comments';

    public $fillable = [
        'content',
        'publication_comment_id',
        'publication_id',
        'user_id',
    ];

    public static function store(CreateAnswerCommentDTO $storeDTO): AnswerComment
    {
        $instance = new self;
        $instance->content = $storeDTO->getContent();
        $instance->publication_comment_id = $storeDTO->getPublicationCommentId();
        $instance->user_id = $storeDTO->getUserId();
        $instance->save();

        return $instance;
    }

    /**
     * Returns a creator relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->select('id', 'name', 'avatar', 'nickname', 'account');
    }

    public function publicationComment(): BelongsTo
    {
        return $this->belongsTo(PublicationComment::class);
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}
