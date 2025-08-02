<?php

namespace Modules\ForceCoin\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\ForceCoin\Database\Factories\SmartContractsFactory;

class SmartContract extends Model
{
    use HasFactory;

    protected $table = 'forcecoin_smart_contracts';

    public $fillable = [
        'id',
        'contract',
    ];

    protected static function newFactory()
    {
        return SmartContractsFactory::new();
    }
}
