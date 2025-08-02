<?php

namespace Modules\Transaction\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Models\User;

class TransactionsResource extends JsonResource
{
    /**
     * @OA\Schema(
     *     schema="TransactionResource",
     *     type="object",
     *     title="Transaction Resource",
     *
     *     @OA\Property(
     *         property="id",
     *         type="integer",
     *         description="Transaction ID"
     *     ),
     *     @OA\Property(
     *         property="transaction_hash",
     *         type="string",
     *         description="Transaction hash"
     *     ),
     *     @OA\Property(
     *         property="from",
     *         type="string",
     *         description="Sender account"
     *     ),
     *     @OA\Property(
     *         property="to",
     *         type="string",
     *         description="Recipient account"
     *     ),
     *     @OA\Property(
     *         property="type",
     *         type="string",
     *         description="Transaction type"
     *     ),
     *     @OA\Property(
     *         property="price",
     *         type="integer",
     *         description="Transaction price"
     *     ),
     *     @OA\Property(
     *         property="lvl",
     *         type="integer",
     *         description="Transaction level"
     *     ),
     *     @OA\Property(
     *         property="timestamp",
     *         type="integer",
     *         description="Timestamp of the transaction"
     *     ),
     *     @OA\Property(
     *         property="user_from",
     *         type="object",
     *         description="Sender user details",
     *         @OA\Property(
     *             property="id",
     *             type="integer",
     *             description="User ID"
     *         ),
     *         @OA\Property(
     *             property="account",
     *             type="string",
     *             description="User account"
     *         ),
     *         @OA\Property(
     *             property="name",
     *             type="string",
     *             description="User name"
     *         ),
     *         @OA\Property(
     *             property="avatar",
     *             type="string",
     *             description="User avatar"
     *         )
     *     ),
     *     @OA\Property(
     *         property="user_to",
     *         type="object",
     *         description="Recipient user details",
     *         @OA\Property(
     *             property="id",
     *             type="integer",
     *             description="User ID"
     *         ),
     *         @OA\Property(
     *             property="account",
     *             type="string",
     *             description="User account"
     *         ),
     *         @OA\Property(
     *             property="name",
     *             type="string",
     *             description="User name"
     *         ),
     *         @OA\Property(
     *             property="avatar",
     *             type="string",
     *             description="User avatar"
     *         )
     *     )
     * )
     */
    public function toArray($request): array
    {
        $result = [
            'id' => $this->id,
            'transaction_hash' => $this->transaction_hash,
            'from' => $this->from,
            'to' => $this->to,
            'type' => $this->type,
            'price' => $this->price,
            'lvl' => $this->lvl,
            'timestamp' => Carbon::parse($this->created_at)->timestamp,
        ];

        $userFrom = User::where('account', $this->from)->first();
        if ($userFrom !== null) {
            $result['user_from'] = [
                'id' => $userFrom->id,
                'account' => $userFrom->account,
                'name' => $userFrom->name,
                'avatar' => $userFrom->avatar,
            ];
        }

        $userTo = User::where('account', $this->to)->first();
        if ($userTo !== null) {
            $result['user_to'] = [
                'id' => $userTo->id,
                'account' => $userTo->account,
                'name' => $userTo->name,
                'avatar' => $userTo->avatar,
            ];
        }

        return $result;
    }
}
