<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Exceptions\InvalidManipulation;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Image extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $guarded = [];

    /**
     * @throws InvalidManipulation
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('desktop')
            ->width(getenv('MEDIA_WIDTH_DESKTOP'))
            ->height(getenv('MEDIA_HEIGHT_DESKTOP'))
            ->format(getenv('MEDIA_FORMAT_FILE'))
            ->quality(getenv('MEDIA_FORMAT_QUALITY'));

        $this->addMediaConversion('mobile')
            ->width(getenv('MEDIA_WIDTH_MOBILE'))
            ->height(getenv('MEDIA_HEIGHT_MOBILE'))
            ->format(getenv('MEDIA_FORMAT_FILE'))
            ->quality(getenv('MEDIA_FORMAT_QUALITY'));
    }
}
