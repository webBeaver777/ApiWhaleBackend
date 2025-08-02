<?php

namespace Modules\ChangeWallet\Pipelines;

use Closure;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;

class Verification
{
    public function handle(?ChangeWallet $model, Closure $next)
    {
        if (empty($model)) {
            return $next($model);
        }

        if ($model->inner_balance_blocked && isset($model->new_account)) {
            if (empty($model->verification) || $model->waiting_verification) {
                $model->setStatus(Status::Verification);
            }

            if ($model->on_verification) {
                $model->setStatus(Status::Waiting);
            }

            if ($model->is_verified) {
                $model->setStatus(Status::InWork);
            }
        }

        return $next($model);
    }
}
