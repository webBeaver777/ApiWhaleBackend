<?php

namespace Modules\ChangeWallet\Observers;

use Illuminate\Validation\ValidationException;
use Modules\ChangeWallet\Models\ChangeWallet;

class ChangeWalletObserver
{
    public function creating(ChangeWallet $model)
    {
        // check user
        if (empty($model->user_id)) {
            throw ValidationException::withMessages([
                'message' => 'user_id is required',
            ]);
        }

        $hasExistsChangeWallets = ChangeWallet::whereUserId($model->user_id)->count() > 0;

        if ($hasExistsChangeWallets) {
            throw ValidationException::withMessages([
                'message' => 'Change wallet already exists',
            ]);
        }
    }

    public function deleting(ChangeWallet $model)
    {
        if ($model->appeals()->exists()) {
            $model->appeals()->delete();
        }
    }
}
