<?php

namespace Modules\TextTestimonial\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\TextTestimonial\Database\Factories\TextTestimonialFactory;
use Modules\User\Models\User;

class TestimonialText extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return TextTestimonialFactory::new();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
