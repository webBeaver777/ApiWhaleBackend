<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\ChangeWallet\Models\ChangeWallet;

class UserVerification extends Model
{
    use HasFactory;

    public $fillable = [
        'applicant_id',
        'verification_id',
        'form_token',
        'status',
        'verified',
        'mode',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function change_wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'user_id', 'user_id');
    }
}
