<?php

namespace Modules\ChangeWallet\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\ChangeWallet\Casts\ChangeWalletNumber;
use Modules\ChangeWallet\Database\Factories\ChangeWalletFactory;
use Modules\ChangeWallet\Enums\Status;
use Modules\User\Models\User;
use Modules\User\Models\UserInnerBalance;
use Modules\User\Models\UserVerification;

class ChangeWallet extends Model
{
    use HasFactory,
        SoftDeletes;

    protected $casts = [
        'number' => ChangeWalletNumber::class,
    ];

    protected $appends = [
        'number',
    ];

    protected static function newFactory(): Factory
    {
        return ChangeWalletFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(UserVerification::class, 'user_id', 'user_id');
    }

    public function appeals(): HasMany
    {
        return $this->hasMany(ChangeWalletAppeal::class, 'wallet_id');
    }

    public function getVerificationAttribute()
    {
        return $this->verifications()
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(ChangeWalletStatus::class, 'wallet_id');
    }

    public function inner_balance_history(): HasMany
    {
        return $this->hasMany(UserInnerBalance::class, 'user_id', 'user_id');
    }

    public function getInnerBalanceAttribute()
    {
        return $this->inner_balance_history()
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function innerBalanceBlocked(): Attribute
    {
        return Attribute::make(
            get: fn () => (bool) $this->inner_balance?->blocked,
        );
    }

    public function getStatusAttribute()
    {
        return $this->statuses()
            ->orderBy('sort_order', 'DESC')
            ->first();
    }

    // verification created and filling
    public function getWaitingVerificationAttribute(): bool
    {
        return isset($this->verification)
            && $this->verification->status === 'unused';
    }

    // verification filled and sent
    public function getOnVerificationAttribute(): bool
    {
        return isset($this->verification)
            && $this->verification->status === 'pending';
    }

    // verification completed with some result
    public function getIsVerifiedAttribute(): bool
    {
        return isset($this->verification)
            && $this->verification->status === 'completed'
            && $this->verification->verified;
    }

    public function setStatus(Status $status): void
    {
        $this->statuses()->updateOrCreate([
            'name' => $status->value,
            'sort_order' => $status->getStatusOrder(),
        ]);
    }
}
