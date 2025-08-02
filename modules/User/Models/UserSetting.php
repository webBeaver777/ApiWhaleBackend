<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    public $timestamps = false;

    public $fillable = [
        'privacy',
        'dashboards',
        'cover',
    ];

    protected $casts = [
        'privacy' => 'array',
        'dashboards' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
