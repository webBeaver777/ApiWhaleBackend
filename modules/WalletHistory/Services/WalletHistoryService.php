<?php

namespace Modules\WalletHistory\Services;

use Modules\WalletHistory\Models\WalletHistory;

class WalletHistoryService
{
    public function index()
    {
        return WalletHistory::query()
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function store($request)
    {
        return WalletHistory::create(
            [
                'user_id' => auth()->id(),
                'title' => $request->title,
                'amount' => $request->amount,
                'amount_type' => $request->amount_type,
                'status' => $request->status,
                'type' => $request->type,
            ]
        );
    }
}
