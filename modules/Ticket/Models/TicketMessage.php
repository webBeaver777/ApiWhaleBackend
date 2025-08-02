<?php

declare(strict_types=1);

namespace Modules\Ticket\Models;

use DateTime;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder;
use Modules\Ticket\EloquentBuilders\TicketMessageEloquentBuilder;
use Modules\Ticket\Models\TicketMessageAttachment as Attachment;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property User $user
 * @property string $message
 * @property bool $is_read
 * @property bool $admin_read
 * @property Collection<TicketMessageAttachment>|TicketMessageAttachment[] $attachments
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 * @method static TicketMessageEloquentBuilder query()
 */
class TicketMessage extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'messages';

    public $fillable = [
        'message',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The relations to eager load on every query.
     *
     * @var string[]
     */
    protected $with = ['attachments', 'user'];

    /**
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): TicketMessageEloquentBuilder
    {
        return new TicketMessageEloquentBuilder($query);
    }

    /**
     * Return a user relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Return attachment relations.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'message_id');
    }
}
