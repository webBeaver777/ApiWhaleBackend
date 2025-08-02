<?php

namespace Modules\ChangeWallet\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Modules\ChangeWallet\Http\RequestQueries\ChangeWalletAppealMessageRequestQuery;
use Modules\ChangeWallet\Models\ChangeWalletAppealMessage;

class ChangeWalletAppealMessageRepository
{
    public function getAll(ChangeWalletAppealMessageRequestQuery $query): LengthAwarePaginator
    {
        return ChangeWalletAppealMessage::where('change_wallet_appeal_id', $query->changeWalletAppealId)
            ->orderByDesc('id')
            ->paginate($query->perPage, page: $query->page);
    }
}
