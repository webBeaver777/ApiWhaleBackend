<?php

namespace Modules\ChangeWallet\Support\Helpers;

use Illuminate\Support\Facades\DB;

class ChangeWalletHelper
{
    public static function hideWalletSymbols($str): ?string
    {
        $length = strlen($str);

        if ($length <= 10) {
            return $str;
        }

        $firstFive = substr($str, 0, 5);
        $lastFive = substr($str, -5);

        return $firstFive.'...'.$lastFive;
    }

    public static function accountOnChanging($account): bool
    {
        $query = DB::table('change_wallets')
            ->select([
                'id',
                'new_account',
            ])
            ->whereNotNull('new_account')
            ->whereRaw('exists(
                    SELECT name
                    FROM change_wallet_statuses cws
                    WHERE cws.id = (SELECT max(cws.id)
                        FROM change_wallet_statuses cws
                        WHERE cws.wallet_id = change_wallets.id
                        GROUP BY cws.wallet_id)
                    AND name IN ("Waiting", "InWork", "Confirmed", "Done")
                )');

        $accountList = $query->pluck('new_account');

        return $accountList->contains($account);
    }
}
