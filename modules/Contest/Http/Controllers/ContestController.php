<?php

declare(strict_types=1);

namespace Modules\Contest\Http\Controllers;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Contest\Http\Requests\IndexRequest;
use Modules\Contest\Http\Resources\ContestResourceCollection;
use Modules\Contest\Repositories\ContestRepository;

class ContestController
{
    public function __construct(
        private readonly ContestRepository $contestRepository,
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/contest",
     *     tags={"Contest"},
     *     summary="Get contests",
     *     operationId="indexContest",
     *
     *     @OA\Parameter(
     *         in="query",
     *         name="perPage",
     *         description="perPage of page items to retrieve",
     *
     *         @OA\Schema(
     *             type="integer",
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *
     *         @OA\JsonContent(
     *             type="array",
     *
     *             @OA\Items(ref="#/components/schemas/ContestResourceCollection")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function index(IndexRequest $request): AnonymousResourceCollection
    {
        return ContestResourceCollection::collection($this->contestRepository->getAll($request->getPerPage()));
    }
}
