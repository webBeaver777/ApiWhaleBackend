<?php

namespace Modules\Terms\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $title
 * @property string $content
 */
class Terms extends Model
{
    use HasFactory;

    protected $guarded = [];
}
