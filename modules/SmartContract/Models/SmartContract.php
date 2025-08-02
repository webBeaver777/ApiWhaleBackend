<?php

namespace Modules\SmartContract\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\SmartContract\Database\Factories\SmartContractFactory;

/**
 * @property int $id
 * @property string $title
 * @property string $contract_code
 * @property string $label
 */
class SmartContract extends Model
{
    use HasFactory;

    public $table = 'smart_contracts';

    public $fillable = [
        'title',
        'contract_code',
        'label',
    ];

    protected static function newFactory(): SmartContractFactory
    {
        return SmartContractFactory::new();
    }
}
