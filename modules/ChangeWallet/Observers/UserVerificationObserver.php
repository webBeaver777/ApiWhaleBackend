<?php

namespace Modules\ChangeWallet\Observers;

use Illuminate\Support\Facades\Log;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\User\Models\UserVerification;

class UserVerificationObserver
{
    //    public function created(UserVerification $model)
    //    {
    //        Log::channel('events')->info($model::class . __FUNCTION__);
    //    }

    public function updated(UserVerification $model)
    {
        if ($model->status === 'pending' && $model->change_wallet instanceof ChangeWallet) {
            $model->change_wallet->setStatus(Status::Waiting);
        }

        if ($model->status === 'completed' && $model->verified && $model->change_wallet instanceof ChangeWallet) {
            $model->change_wallet->setStatus(Status::InWork);
        }
    }
}
