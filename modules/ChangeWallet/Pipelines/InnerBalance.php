<?php

namespace Modules\ChangeWallet\Pipelines;

use Closure;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;

class InnerBalance
{
    public function handle(?ChangeWallet $model, Closure $next)
    {
        if ($model === null) {
            return $next($model);
        }

        if ($model->inner_balance_blocked && empty($model->new_account)) {
            $model->setStatus(Status::Blocked);
        }

        return $next($model);
    }
}
