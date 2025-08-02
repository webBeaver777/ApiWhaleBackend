<?php

namespace Modules\Publication\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Publication\Database\Factories\PublicationCommentFactory;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property string $content
 * @property int $user_id
 * @property User $user
 * @property int $publication_id
 * @property Publication $publication
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class PublicationComment extends Model
{
    use HasFactory;

    public $fillable = [
        'content',
        'user_id',
    ];

    protected static function newFactory()
    {
        return PublicationCommentFactory::new();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }

    public function answerComments(): HasMany
    {
        return $this->hasMany(AnswerComment::class);
    }
}
