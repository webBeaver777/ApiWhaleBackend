<?php

namespace Modules\ChangeWallet\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\ChangeWallet\Database\Factories\ChangeWalletAppealMessageFactory;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int $change_wallet_appeal_id
 * @property int $user_id
 * @property User $user
 * @property string $message
 * @property bool $is_read
 * @property bool $admin_read
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class ChangeWalletAppealMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'change_wallet_appeal_id',
        'user_id',
        'message',
        'is_read',
        'admin_read',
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
    protected $with = ['user'];

    protected static function newFactory(): ChangeWalletAppealMessageFactory
    {
        return ChangeWalletAppealMessageFactory::new();
    }

    /**
     * Return a user relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ChangeWalletAppealMessageFile::class, 'message_id', 'id');
    }
}
