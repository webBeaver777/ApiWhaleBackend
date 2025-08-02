<?php

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Ticket\Database\Factories\FaqFactory;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ru',
        'content_ru',
        'title_en',
        'content_en',
        'title_ch',
        'content_ch',
        'faq_category_id',
    ];

    public $timestamps = false;

    protected static function newFactory()
    {
        return FaqFactory::new();
    }
}
