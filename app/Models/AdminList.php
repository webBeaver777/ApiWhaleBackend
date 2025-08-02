<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\User;

class AdminList extends Model
{
    use HasFactory;

    public $table = 'admins';

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'id');
    }

    public function rememberToken(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->user->remember_token,
        );
    }
}
