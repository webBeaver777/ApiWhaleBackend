<?php

namespace Modules\TestimonialVideo\Models;

use App\Models\AdminList;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $creator_id
 * @property string $person_name
 * @property int $rating
 * @property string $video_link
 * @property string $image_mobile
 * @property string $image_desktop
 * @property bool $priority
 * @property Carbon created_at
 */
class VideoTestimonial extends Model
{
    use HasFactory;

    protected $table = 'video_testimonials';

    protected $fillable = [
        'title',
        'description',
        'creator_id',
        'person_name',
        'rating',
        'video_link',
        'priority',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(AdminList::class);
    }

    public function getImage(): string
    {
        return 'test';
    }
}
