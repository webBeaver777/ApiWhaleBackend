<?php

declare(strict_types=1);

namespace Modules\Notification\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Modules\Notification\Database\Factories\NotificationStatusFactory;
use Modules\Notification\EloquentBuilders\NotificationStatusEloquentBuilder;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $notification_id
 * @property Notification $notification
 * @property int $user_id
 * @property User $user
 * @property DateTime $read_at
 *
 * @method static NotificationStatusEloquentBuilder query()
 */
class NotificationStatus extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'read_at' => 'datetime',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'notification_id',
        'user_id',
        'read_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create a new factory instance for the variable.
     */
    protected static function newFactory(): NotificationStatusFactory
    {
        return NotificationStatusFactory::new();
    }

    /**
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): NotificationStatusEloquentBuilder
    {
        return new NotificationStatusEloquentBuilder($query);
    }
}
