<?php

namespace Modules\ChangeWallet\Services;

use Modules\ChangeWallet\DTO\UpdateInnerBalanceDTO;
use Modules\ChangeWallet\Repositories\InnerBalanceRepository;
use Modules\User\Models\UserInnerBalance;

class InnerBalanceService
{
    public function __construct(
        private readonly InnerBalanceRepository $innerBalanceRepository
    ) {}

    public function update(UpdateInnerBalanceDTO $updateInnerBalanceDTO): UserInnerBalance
    {
        return $this->innerBalanceRepository->update($updateInnerBalanceDTO);
    }
}
