<?php

declare(strict_types=1);

namespace Modules\Variable\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use Modules\OpenApi\Attributes as OpenApi;
use Modules\Variable\Http\RequestQueries\VariableRequestQuery;
use Modules\Variable\Http\Requests\VariableIndexRequest;
use Modules\Variable\Http\Resources\VariableResourceCollection;
use Modules\Variable\Repositories\VariableRepository;
use OpenApi\Attributes as OA;

class VariableController extends BaseController
{
    /**
     * Variable repository.
     */
    private VariableRepository $variables;

    /**
     * Constructor.
     */
    public function __construct(VariableRepository $posts)
    {
        $this->variables = $posts;
    }

    /**
     * Return a listing of the variables.
     */
    #[OA\Get(path: '/api/v1/variables', tags: ['Variable'])]
    #[OpenApi\Parameters\Query\ListStrings('keys')]
    #[OpenApi\Responses\Success('VariableCollection')]
    #[OpenApi\Responses\Unprocessable]
    public function index(VariableIndexRequest $request): VariableResourceCollection
    {
        $query = VariableRequestQuery::make($request);
        $variables = $this->variables->getAll($query);

        return new VariableResourceCollection($variables);
    }
}
