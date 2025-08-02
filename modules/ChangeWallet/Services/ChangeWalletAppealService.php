<?php

namespace Modules\ChangeWallet\Services;

use Modules\ChangeWallet\DTO\CreateChangeWalletAppealDTO;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;
use Modules\ChangeWallet\Repositories\ChangeWalletAppealRepository;

class ChangeWalletAppealService
{
    private ChangeWalletAppealRepository $changeWalletAppealRepository;

    public function __construct(ChangeWalletAppealRepository $changeWalletAppealRepository)
    {
        $this->changeWalletAppealRepository = $changeWalletAppealRepository;
    }

    public function create(CreateChangeWalletAppealDTO $changeWalletAppealDTO): ChangeWalletAppeal
    {
        $changeWalletAppeal = $this->changeWalletAppealRepository->create($changeWalletAppealDTO);

        $changeWalletAppeal->messages()->create([
            'message' => $changeWalletAppeal->description,
            'user_id' => $changeWalletAppeal->wallet->user_id,
            'is_read' => true,
        ]);

        return $changeWalletAppeal;
    }
}
