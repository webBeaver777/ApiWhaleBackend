<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     *
     * @OA\Schema(
     *     schema="UserTransactionResource",
     *     type="object",
     *
     *     @OA\Property(
     *         property="type",
     *         type="string"
     *     ),
     *     @OA\Property(
     *         property="transaction_hash",
     *         type="string"
     *     ),
     *     @OA\Property(
     *         property="price",
     *         type="number",
     *         format="float"
     *     ),
     *     @OA\Property(
     *         property="lvl",
     *         type="integer",
     *         format="int32"
     *     ),
     *     @OA\Property(
     *         property="created_at",
     *         type="string",
     *         format="date-time"
     *     ),
     *     @OA\Property(
     *         property="from",
     *         type="object",
     *         ref="#/components/schemas/UserShortResource"
     *     ),
     *     @OA\Property(
     *         property="to",
     *         type="object",
     *         ref="#/components/schemas/UserShortResource"
     *     )
     * )
     */
    public function toArray($request)
    {
        return [
            'type' => $this->type,
            'transaction_hash' => $this->transaction_hash,
            'price' => $this->price,
            'lvl' => $this->lvl,
            'created_at' => $this->created_at,
            'from' => UserShortResource::make($this->userFrom),
            'to' => UserShortResource::make($this->userTo),
        ];
    }
}
