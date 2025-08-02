<?php

declare(strict_types=1);

namespace Modules\User\Models;

use App\Models\User as BaseUser;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $account
 * @property string $nickname
 * @property string $avatar
 * @property string $avatar_path
 * @property bool $updateEmail
 * @property LevelReactivation|null $levelReactivation
 * @property bool $reactivation
 * @property string|null $classic
 *
 * @method static find(int $user_id)
 */
class User extends BaseUser
{
    public function settings()
    {
        return $this->hasOne(UserSetting::class)->withDefault([
            'privacy' => [
                'tactile' => 0,
                'nft' => 0,
                'uniteverse' => 0,
                'likes' => 0,
            ],
        ]);
    }

    /**
     * Returns an avatar URL.
     */
    public function avatar(): Attribute
    {
        $url = $this->getUrl();

        return Attribute::make(
            get: fn (?string $value) => $value
                ? "$url/$value"
                : "$url/images/avatar.jpg",
        );
    }

    /**
     * Returns an avatar URL.
     */
    public function cover(): Attribute
    {
        $url = $this->getUrl();

        return Attribute::make(
            get: fn () => isset($this->settings?->cover)
                ? sprintf('%s/%s', $url, $this->settings->cover)
                : null,
        );
    }

    private function getUrl(): string
    {
        return config(sprintf('filesystems.disks.%s.url', env('FILES_PROVIDER', 'do')));
    }

    /**
     * Returns an avatar path.
     */
    public function avatarPath(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => $attributes['avatar'],
        );
    }

    /**
     * Returns an cover path.
     */
    public function coverPath(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->settings?->cover,
        );
    }

    /**
     * Returns privacy.
     */
    public function privacy(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->settings?->privacy,
        );
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(UserVerification::class);
    }

    public function getVerificationAttribute()
    {
        return $this->verifications()
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function innerBalance(): HasOne
    {
        return $this->hasOne(UserInnerBalance::class);
    }

    public function parentUser(): BelongsTo
    {
        return $this->belongsTo($this, 'parent', 'account');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany($this, 'parent', 'account');
    }

    public static function getByName($name)
    {
        return self::query()->where('name', $name)->firstOrFail();
    }

    public function inner_balance_history(): HasMany
    {
        return $this->hasMany(UserInnerBalance::class);
    }

    public function getInnerBalanceAttribute()
    {
        return $this->inner_balance_history()
            ->orderBy('id', 'DESC')
            ->first();
    }

    /**
     * Get the level reactivation record associated with the user.
     */
    public function levelReactivation(): HasOne
    {
        return $this->hasOne(LevelReactivation::class);
    }
}
