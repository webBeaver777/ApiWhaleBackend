<?php

namespace Modules\ChangeWallet\Observers;

use Modules\ChangeWallet\Events\ChangeWalletStatusEvent;
use Modules\ChangeWallet\Models\ChangeWalletStatus;

class ChangeWalletStatusObserver
{
    public function created(ChangeWalletStatus $model)
    {
        event(new ChangeWalletStatusEvent([
            'title' => 'Change wallet status changed',
            'content' => 'Status changed to '.$model->name,
            'listeners' => [
                $model->wallet->user->id,
            ],
        ]));
    }
}
