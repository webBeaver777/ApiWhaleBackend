<?php

namespace Modules\ChangeWallet\Observers;

use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\User\Models\UserInnerBalance;

class UserInnerBalanceObserver
{
    public function created(UserInnerBalance $model)
    {
        if ($model->blocked === 1 && $model->change_wallet instanceof ChangeWallet) {
            $model->change_wallet->setStatus(Status::Blocked);
        }
    }
}
