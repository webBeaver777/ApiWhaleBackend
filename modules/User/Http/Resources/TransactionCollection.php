<?php

declare(strict_types=1);

namespace Modules\User\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class TransactionCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     *
     * @OA\Schema(
     *     schema="TransactionCollection",
     *     type="object",
     *
     *     @OA\Property(
     *         property="data",
     *         type="array",
     *
     *         @OA\Items(ref="#/components/schemas/UserTransactionResource")
     *     ),
     *
     *     @OA\Property(
     *         property="meta",
     *         type="object",
     *         @OA\Property(
     *             property="total",
     *             type="integer",
     *             format="int32"
     *         ),
     *         @OA\Property(
     *             property="count",
     *             type="integer",
     *             format="int32"
     *         ),
     *         @OA\Property(
     *             property="current_page",
     *             type="integer",
     *             format="int32"
     *         ),
     *         @OA\Property(
     *             property="total_pages",
     *             type="integer",
     *             format="int32"
     *         )
     *     )
     * )
     */
    public function toArray($request)
    {
        return [
            'data' => UserTransactionResource::collection($this->collection),
        ];
    }

    /**
     * Set custom wrapper only with meta
     *
     * @return void
     */
    public function withResponse($request, $response)
    {
        $jsonResponse = json_decode($response->getContent(), true);
        unset($jsonResponse['links'],$jsonResponse['meta']);
        $response->setContent(json_encode(array_merge($jsonResponse, ['meta' => [
            'total' => $this->total(),
            'count' => $this->count(),
            'current_page' => $this->currentPage(),
            'total_pages' => $this->lastPage(),
        ]])));
    }
}
