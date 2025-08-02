<?php

namespace Modules\Transaction\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Transaction\Database\Factories\TransactionFactory;
use Modules\User\Models\User;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'from',
        'to',
        'type',
        'transaction_hash',
        'price',
        'lvl',
    ];

    protected static function newFactory()
    {
        return TransactionFactory::new();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function userFrom()
    {
        return $this->belongsTo(User::class, 'from', 'account');
    }

    public function userTo()
    {
        return $this->belongsTo(User::class, 'to', 'account');
    }
}
