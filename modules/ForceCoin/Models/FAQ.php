<?php

namespace Modules\ForceCoin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\ForceCoin\Database\Factories\FAQFactory;

class FAQ extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_faq';

    public $fillable = [
        'id',
        'question',
        'answer',
    ];

    protected static function newFactory()
    {
        return FAQFactory::new();
    }
}
