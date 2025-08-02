<?php

declare(strict_types=1);

namespace Modules\TestimonialVideo\Http\OpenApi\Schemas;

use Modules\OpenApi\Attributes\Schemas\ResourceCollection;

#[\Attribute]
class VideoTestimonialCollectionSchema extends ResourceCollection
{
    public function __construct()
    {
        parent::__construct('VideoTestimonial');
    }
}
