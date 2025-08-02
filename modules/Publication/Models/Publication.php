<?php

namespace Modules\Publication\Models;

use App\Models\Image;
use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Publication\Database\Factories\PublicationFactory;
use Modules\Publication\DTO\StoreDTO;
use Modules\User\Models\User;

/**
 * @property int $id
 * @property string $content
 * @property string $img_desktop
 * @property string $img_mobile
 * @property int $image_id
 * @property int $creator_id
 * @property int $like_count
 * @property User $creator
 * @property DateTime $created_at
 * @property DateTime $updated_at
 * @property mixed $config
 */
class Publication extends Model
{
    use HasFactory;

    public $table = 'publications';

    public $fillable = [
        'content',
        'image_id',
        'creator_id',
        'like_count',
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

    protected static function newFactory()
    {
        return PublicationFactory::new();
    }

    /**
     * Returns a publication likes relation.
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PublicationLike::class);
    }

    /**
     * Returns a creator relation.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class)->select('id', 'name', 'avatar', 'nickname', 'account');
    }

    public static function store(StoreDTO $storeDTO): Publication
    {
        $instance = new self;
        $instance->content = $storeDTO->getContent();
        $instance->image_id = $storeDTO->getImageId();
        $instance->creator_id = $storeDTO->getCreatorId();

        return $instance;
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PublicationComment::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AnswerComment::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class);
    }

    public function config()
    {
        return $this->hasOne(PublicationConfig::class);
    }

    public function getImageDesktop(): string
    {
        $item = $this->image()->first();

        return $item ? $item->getFirstMedia('images')->getUrl() : '';
    }

    public function getImageMobile(): string
    {
        $item = $this->image()->first();

        return $item ? $item->getFirstMedia('images')->getUrl() : '';
    }

    public function myLike()
    {
        $myLike = false;

        // check my like
        if (auth()->id() !== null) {
            $publicationLikes = $this->likes->pluck('user_id');

            if ($publicationLikes->contains(auth()->id())) {
                $myLike = true;
            }
        }

        return $myLike;
    }

    public function getCount(): int
    {
        return $this->comments_count + $this->answers_count;
    }
}
