<?php

namespace Modules\WalletHistory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\WalletHistory\Database\Factories\WalletHistoryFactory;

class WalletHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory(): WalletHistoryFactory
    {
        return WalletHistoryFactory::new();
    }
}
