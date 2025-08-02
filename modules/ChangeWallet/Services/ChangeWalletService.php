<?php

namespace Modules\ChangeWallet\Services;

use Illuminate\Pipeline\Pipeline;
use Modules\ChangeWallet\Enums\Status;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Pipelines\InnerBalance;
use Modules\ChangeWallet\Pipelines\Ready;
use Modules\ChangeWallet\Pipelines\Verification;

class ChangeWalletService
{
    public function wallet($user): ChangeWallet
    {
        $wallet = ChangeWallet::whereUserId($user->id)->first();

        if (! $wallet instanceof ChangeWallet) {
            $wallet = new ChangeWallet;
            $wallet->user()->associate($user);
            $wallet->save();
        }

        return $wallet;
    }

    public function get($user)
    {
        return ChangeWallet::whereUserId($user->id)->first();
    }

    public function pipeline($wallet)
    {
        return app(Pipeline::class)
            ->send($wallet)
            ->through([
                InnerBalance::class,
                Verification::class,
                Ready::class,
            ])
            ->then(fn ($wallet) => $wallet);
    }

    public function newAccount($wallet, $new_account): void
    {
        if (
            isset($wallet->status)
            && $wallet->status->name === Status::Blocked->value
        ) {
            $wallet->new_account = $new_account;
            $wallet->save();
        }
    }

    public function changeAccount($wallet, $new_account): void
    {
        if (
            isset($wallet->status)
            && $wallet->status->name === Status::Verification->value
        ) {
            $wallet->new_account = $new_account;
            $wallet->save();
        }
    }
}
