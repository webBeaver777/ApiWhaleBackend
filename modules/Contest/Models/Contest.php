<?php

namespace Modules\Contest\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Modules\Translation\Models\Translation;

/**
 * @property int $id
 * @property string $status
 * @property Carbon $date_of
 * @property Carbon $date_to
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * RELATIONS
 * @property Collection $content
 */
class Contest extends Model
{
    use HasFactory;

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ENDED = 'ended';

    protected $table = 'contests';

    protected $with = ['title', 'content', 'desc'];

    public function translatable(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function title(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'title');
    }

    public function desc(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'desc');
    }

    public function content(): MorphMany
    {
        return $this->translatable()->where('field', '=', 'content');
    }

    public function getContent(): Collection
    {
        return $this->content;
    }

    public function getContentByLanguage(string $language): ?Translation
    {
        $translation = $this->content()->where('language', $language)->first();

        /* @var Translation $translation * */
        return $translation;
    }

    public function getStatus()
    {
        $now = now();

        $start = \Carbon\Carbon::parse($this->date_of);
        $end = \Carbon\Carbon::parse($this->date_to);

        if ($now->lessThan($start)) {
            return self::STATUS_UPCOMING;
        } elseif ($now->greaterThanOrEqualTo($start) && $now->lessThan($end)) {
            return self::STATUS_ONGOING;
        } else {
            return self::STATUS_ENDED;
        }
    }

    public function getWinner()
    {
        return json_decode($this->winner);
    }
}
