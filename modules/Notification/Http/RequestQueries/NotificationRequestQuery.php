<?php

declare(strict_types=1);

namespace Modules\Notification\Http\RequestQueries;

use Illuminate\Http\Request;

class NotificationRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        readonly public ?int $userId = null,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request): self
    {
        return new self(
            userId: $request->input('user_id'),
        );
    }
}
