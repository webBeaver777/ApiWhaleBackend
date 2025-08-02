<?php

declare(strict_types=1);

namespace Modules\Post\Models;

use DateTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Modules\Post\Database\Factories\PostFactory;
use Modules\Post\EloquentBuilders\PostEloquentBuilder;

/**
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string $name_ru
 * @property string $body
 * @property string $type
 * @property string $short_body
 * @property string $body_ru
 * @property string $short_body_ru
 * @property string $img
 * @property string $img_ru
 * @property PostCategory $category
 * @property DateTime $date_event
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 * @method static PostEloquentBuilder query()
 */
class Post extends Model
{
    use HasFactory;

    /**
     * Number of words for a short body.
     */
    private const SHORT_BODY_CHARACTER_NUMBER = 250;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'name_ru',
        'body',
        'body_ru',
        'img',
        'img_ru',
        'category_id',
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

    protected $withCount = ['comments', 'answers'];

    /**
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): PostEloquentBuilder
    {
        return new PostEloquentBuilder($query);
    }

    /**
     * Returns a category relation.
     */
    public function category(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class, 'category_posts', 'post_id', 'category_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PostAnswerComment::class);
    }

    public function getCount()
    {
        return $this->comments_count + $this->answers_count;
    }

    /**
     * Returns a short body.
     */
    public function shortBody(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $string = Str::of($attributes['body'])
                    ->stripTags()
                    ->limit(self::SHORT_BODY_CHARACTER_NUMBER)
                    ->toString();

                return html_entity_decode($string);
            },
        );
    }

    /**
     * Returns a short body.
     */
    public function shortBodyRu(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): string {
                $string = Str::of($attributes['body_ru'])
                    ->stripTags()
                    ->limit(self::SHORT_BODY_CHARACTER_NUMBER)
                    ->toString();

                return html_entity_decode($string);
            },
        );
    }

    /**
     * Returns an image.
     */
    public function imgPath(): Attribute
    {
        return Attribute::make(
            get: fn () => isset($this->img) && $this->img
                ? sprintf('%s/%s', config('filesystems.disks.do.url'), $this->img)
                : null,
        );
    }

    /**
     * Returns an image.
     */
    public function imgPathRu(): Attribute
    {
        return Attribute::make(
            get: fn () => isset($this->img_ru) && $this->img_ru
                ? sprintf('%s/%s', config('filesystems.disks.do.url'), $this->img_ru)
                : null,
        );
    }

    public function myLike(): Attribute
    {
        $myLike = false;

        // check my like
        if (auth()->id() !== null) {
            $postLikes = Cache::get(sprintf('post.%s', $this->id));

            if (empty($postLikes)) {
                $postLikes = $this->likes->pluck('user_id');

                Cache::put(sprintf('post.%s', $this->id), $postLikes);
            }

            if ($postLikes->contains(auth()->id())) {
                $myLike = true;
            }
        }

        return Attribute::make(
            get: fn () => $myLike,
        );
    }

    protected static function newFactory()
    {
        return PostFactory::new();
    }
}
