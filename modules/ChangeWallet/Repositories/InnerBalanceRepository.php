<?php

namespace Modules\ChangeWallet\Repositories;

use Modules\ChangeWallet\DTO\UpdateInnerBalanceDTO;
use Modules\User\Models\UserInnerBalance;

class InnerBalanceRepository
{
    public function update(UpdateInnerBalanceDTO $dto): UserInnerBalance
    {
        // check transaction by hash
        $userInnerBalance = UserInnerBalance::query()
            ->whereUserId($dto->getUserId())
            ->whereHash($dto->getHash())
            ->first();

        // if empty create new
        if (empty($userInnerBalance)) {
            $userInnerBalance = new UserInnerBalance;
            $userInnerBalance->hash = $dto->getHash();
            $userInnerBalance->blocked = $dto->getBlocked();
            $userInnerBalance->user_id = $dto->getUserId();
            $userInnerBalance->save();
        }

        return $userInnerBalance;
    }
}
