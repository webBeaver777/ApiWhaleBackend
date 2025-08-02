<?php

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Ticket\Database\Factories\FaqCategoryFactory;

class FaqCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_ru',
        'category_en',
        'category_ch',
    ];

    public $timestamps = false;

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    protected static function newFactory()
    {
        return FaqCategoryFactory::new();
    }
}
