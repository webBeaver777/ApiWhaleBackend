<?php

declare(strict_types=1);

namespace Modules\Post\Http\RequestQueries;

use Illuminate\Http\Request;

class PostRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        public ?array $categoryIds = null,
        public ?string $categoryTopic = null,
        public int $page = 1,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request): self
    {
        return new self(
            categoryIds: $request->input('category_ids'),
            categoryTopic: $request->input('category_topic'),
            page: $request->input('page', 1),
        );
    }
}
