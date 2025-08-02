<?php

declare(strict_types=1);

namespace Modules\ChangeWallet\Http\RequestQueries;

use Illuminate\Http\Request;

class ChangeWalletAppealMessageRequestQuery
{
    /**
     * Constructor.
     */
    public function __construct(
        readonly public ?int $changeWalletAppealId = null,
        readonly public int $perPage = 10,
        readonly public int $page = 1,
    ) {}

    /**
     * Create an instance from a request.
     */
    public static function make(Request $request, ?int $changeWalletAppealId = null): self
    {
        return new self(
            changeWalletAppealId: $changeWalletAppealId,
            perPage: (int) $request->input('per_page', 10),
            page: (int) $request->input('page', 1),
        );
    }
}
