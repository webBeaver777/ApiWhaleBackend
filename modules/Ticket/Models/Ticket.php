<?php

declare(strict_types=1);

namespace Modules\Ticket\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Modules\Ticket\Database\Factories\TicketFactory;
use Modules\Ticket\EloquentBuilders\TicketEloquentBuilder;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $admin_id
 * @property User $admin
 * @property int $user_id
 * @property User $user
 * @property int|null $topic_id
 * @property string|null $custom_topic
 * @property int $status_id
 * @property TicketStatus $status
 * @property string $email
 * @property int $unread_count
 * @property DateTime $incident_date
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 * @method static TicketEloquentBuilder query()
 */
class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'topic_id',
        'incident_date',
        'custom_topic',
        'admin_id',
        'user_id',
        'status_id',
        'email',
        'allow_feedback',
        'feedback',
        'rank',
        'duplicate_id',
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
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): TicketEloquentBuilder
    {
        return new TicketEloquentBuilder($query);
    }

    protected static function newFactory()
    {
        return TicketFactory::new();
    }

    /**
     * Return a topic relation.
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(TicketTopic::class);
    }

    /**
     * Return a status relation.
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(TicketStatus::class);
    }

    /**
     * Return an admin relation.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Return a user relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function makeRead()
    {
        $this->messages()->update([
            'is_read' => true,
        ]);
    }
}
