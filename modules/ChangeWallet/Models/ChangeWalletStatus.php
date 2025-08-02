<?php

namespace Modules\ChangeWallet\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChangeWalletStatus extends Model
{
    use HasFactory;

    public $fillable = [
        'name',
        'sort_order',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'wallet_id');
    }
}
