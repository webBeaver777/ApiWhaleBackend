<?php

declare(strict_types=1);

namespace Modules\Publication\Http\RequestQueries;

use Illuminate\Http\Request;

class PublicationRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct() {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request): self
    {
        return new self;
    }
}
