<?php

namespace Modules\ChangeWallet\DTO;

use Modules\ChangeWallet\Http\Requests\CreateChangeWalletAppealRequest;
use Modules\ChangeWallet\Models\ChangeWallet;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

class CreateChangeWalletAppealDTO
{
    private int $walletId;

    private string $status;

    private string $description;

    public function __construct(CreateChangeWalletAppealRequest $request)
    {
        $user_id = auth()->id();
        $wallet = ChangeWallet::whereUserId($user_id)->first();
        $this->setWalletId($wallet->id);
        $this->setStatus(ChangeWalletAppeal::STATUS_NEW);
        $this->setDescription($request->get('description'));
    }

    public function getWalletId(): int
    {
        return $this->walletId;
    }

    public function setWalletId(int $walletId): void
    {
        $this->walletId = $walletId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}
