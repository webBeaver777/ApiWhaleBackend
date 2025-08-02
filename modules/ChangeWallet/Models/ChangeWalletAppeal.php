<?php

namespace Modules\ChangeWallet\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\ChangeWallet\Database\Factories\ChangeWalletAppealFactory;
use Modules\ChangeWallet\DTO\CreateChangeWalletAppealDTO;

/**
 * @property int $id
 * @property int $wallet_id
 * @property string $status
 * @property string $description
 * @property string $created_at
 * @property string $updated_ats
 */
class ChangeWalletAppeal extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_NEW = 'new';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    protected $table = 'change_wallet_appeals';

    protected $fillable = [
        'wallet_id',
        'status',
        'description',
    ];

    protected static function newFactory()
    {
        return ChangeWalletAppealFactory::new();
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'wallet_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChangeWalletAppealMessage::class);
    }

    public static function store(CreateChangeWalletAppealDTO $changeWalletAppealDTO): ChangeWalletAppeal
    {
        $instance = new self;

        $instance->wallet_id = $changeWalletAppealDTO->getWalletId();
        $instance->status = $changeWalletAppealDTO->getStatus();
        $instance->description = $changeWalletAppealDTO->getDescription();

        return $instance;
    }
}
