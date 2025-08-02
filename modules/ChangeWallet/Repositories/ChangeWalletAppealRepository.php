<?php

namespace Modules\ChangeWallet\Repositories;

use Modules\ChangeWallet\DTO\CreateChangeWalletAppealDTO;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

class ChangeWalletAppealRepository
{
    public function create(CreateChangeWalletAppealDTO $changeWalletAppealDTO): ChangeWalletAppeal
    {
        $changeWalletAppeal = ChangeWalletAppeal::store($changeWalletAppealDTO);
        $changeWalletAppeal->save();

        return $changeWalletAppeal;
    }
}
