<?php

namespace Modules\Publication\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $user_id
 * @property User $user
 * @property int $publication_id
 * @property Publication $publication
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class PublicationLike extends Model
{
    use HasFactory;

    public $table = 'publication_likes';

    public $fillable = [
        'publication_id',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'incident_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Returns a publication relation.
     */
    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    /**
     * Returns a user relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
