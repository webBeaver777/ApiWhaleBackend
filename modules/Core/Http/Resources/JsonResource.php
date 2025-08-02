<?php

declare(strict_types=1);

namespace Modules\Core\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource as BaseJsonResource;

/**
 * @property mixed $resource
 */
class JsonResource extends BaseJsonResource
{
    /**
     * Status code.
     */
    private int $statusCode;

    /**
     * Create a new resource instance.
     *
     * @param  mixed  $resource
     * @return void
     */
    public function __construct($resource, int $code = 200)
    {
        parent::__construct($resource);
        $this->statusCode = $code;
    }

    /**
     * {@inheritDoc}
     */
    public function withResponse(Request $request, JsonResponse $response): void
    {
        $response->setStatusCode($this->statusCode);
    }
}
