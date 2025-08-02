<?php

declare(strict_types=1);

namespace Modules\Notification\Models;

use ALajusticia\Expirable\Traits\Expirable;
use DateTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Query\Builder;
use Modules\Notification\Database\Factories\NotificationFactory;
use Modules\Notification\EloquentBuilders\NotificationEloquentBuilder;
use Modules\Translation\Models\Translation;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property int|null $user_id
 * @property User|null $user
 * @property Collection<Translation> $translatable
 * @property Collection<Translation> $title
 * @property Collection<Translation> $content
 * @property string $type
 * @property NotificationStatus $status
 * @property NotificationStatus[] $statuses
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 * @method static NotificationEloquentBuilder query()
 */
class Notification extends Model
{
    use Expirable,
        HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'type',
        'event',
        'payload',
        'is_visible',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'payload' => 'array',
    ];

    /**
     * The relations to eager load on every query.
     *
     * @var string[]
     */
    protected $with = ['title', 'content', 'status', 'user'];

    /**
     * Create a new factory instance for the variable.
     */
    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }

    /**
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): NotificationEloquentBuilder
    {
        return new NotificationEloquentBuilder($query);
    }

    /**
     * Return a user relation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Return all status relations.
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(NotificationStatus::class);
    }

    /**
     * Return a single status relation.
     */
    public function status(): HasOne
    {
        return $this->hasOne(NotificationStatus::class)
            // filter by user status
            ->where('user_id', auth()->id())->withDefault([
                'is_read' => false,
            ]
            );
    }

    /**
     * Return a translatable relations.
     */
    public function translatable(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    /**
     * Return a title relations.
     */
    public function title(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'title');
    }

    /**
     * Return a content relations.
     */
    public function content(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'content');
    }

    public static function defaultExpiresAt()
    {
        return now()->addMonths(3);
    }

    public function payload(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->getPayload($value),
        );
    }

    /**
     * @throws \JsonException
     */
    private function getPayload(?string $value): ?array
    {
        if ($value === null) {
            return null;
        }

        $payload = json_decode($value, true, 512, JSON_THROW_ON_ERROR);

        if (isset($payload['avatar'])) {
            $payload['avatar'] = $this->getUrl().'/'.$payload['avatar'];
        }

        return $payload;
    }

    private function getUrl(): string
    {
        return config(sprintf('filesystems.disks.%s.url', env('FILES_PROVIDER', 'do')));
    }
}
