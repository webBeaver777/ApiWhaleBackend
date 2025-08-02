<?php

namespace Modules\TestimonialVideo\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\TestimonialVideo\Models\VideoTestimonial;

class VideoTestimonialRepository
{
    public function get(): Collection
    {
        return VideoTestimonial::orderBy('priority', 'DESC')->get();
    }
}
