<?php

namespace Modules\ChangeWallet\Pipelines;

use Closure;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Services\ChangeWalletService;

class Ready
{
    public function __construct(
        private readonly ChangeWalletService $changeWalletService,
    ) {}

    public function handle(?ChangeWallet $model, Closure $next)
    {
        if ($model === null) {
            return $next($model);
        }

        if (
            isset($model->status) && in_array($model->status->name, [
                Status::Rejected->value,
                Status::Done->value,
            ], true)
        ) {
            // if we have Rejected, Done we have to delete this application
            $model->delete();

            // create new
            $model = $this->changeWalletService->wallet(auth()->user());

            // and go through pipeline
            $this->changeWalletService->pipeline($model);
        }

        return $next($model);
    }
}
