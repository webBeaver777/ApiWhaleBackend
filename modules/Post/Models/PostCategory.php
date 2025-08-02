<?php

declare(strict_types=1);

namespace Modules\Post\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Post\Database\Factories\PostCategoryFactory;

/**
 * @property int $id
 * @property string $name
 * @property string $name_ru
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class PostCategory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'name_ru',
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
     * Returns a category relation.
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'category_posts', 'category_id');
    }

    protected static function newFactory()
    {
        return PostCategoryFactory::new();
    }
}
