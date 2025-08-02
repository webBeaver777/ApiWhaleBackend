<?php

namespace Modules\Publication\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $type
 * @property int $rating
 */
class PublicationDiscoverConfig extends Model
{
    use HasFactory;

    protected $table = 'publication_discover_configs';

    protected $fillable = [
        'type',
        'rating',
    ];

    public static function getLikeRating(): int
    {
        return self::where('type', 'like')->first()->rating ?? 1;
    }

    public static function getCommentRating(): int
    {
        return self::where('type', 'comment')->first()->rating ?? 1;
    }

    public static function getViewRating(): int
    {
        return self::where('type', 'view')->first()->rating ?? 1;
    }

    public static function getData(): Collection
    {
        return self::pluck('rating', 'type');
    }
}
