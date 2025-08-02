<?php

namespace Modules\NotificationUsers\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\NotificationUsers\DTO\NotificationUserDTO;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $user_id
 * @property string $provider
 * @property array $blocked
 * @property User $user
 */
class NotificationUser extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notification_users';

    public $fillable = [
        'blocked',
        'user_id',
        'provider',
    ];

    /**
     * Returns a user relation.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Accessor for the `blocked` attribute.
     */
    public function getBlockedAttribute($value)
    {
        return json_decode($value, true);
    }

    /**
     * Mutator for the `blocked` attribute.
     */
    public function setBlockedAttribute($value)
    {
        $this->attributes['blocked'] = json_encode($value);
    }

    public static function store(NotificationUserDTO $notificationUserDTO): NotificationUser
    {
        $instance = new self;
        $notifications = config('notification.list');
        $notification = collect($notifications)->firstWhere('id', $notificationUserDTO->getNotificationId());

        $instance->user_id = $notificationUserDTO->getUserId();
        $instance->provider = $notificationUserDTO->getProvider();
        $blocked = [];

        if (! $notificationUserDTO->getActive()) {
            $blocked[] = $notification['id'];
        }

        $instance->blocked = $blocked;

        return $instance;
    }
}
