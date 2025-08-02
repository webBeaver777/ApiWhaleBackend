<?php

declare(strict_types=1);

namespace Modules\Variable\Http\RequestQueries;

use Illuminate\Http\Request;

class VariableRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        public ?array $keys = null,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request): self
    {
        return new self(
            keys: $request->input('keys'),
        );
    }
}
