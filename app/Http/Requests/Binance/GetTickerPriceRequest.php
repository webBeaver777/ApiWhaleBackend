<?php

declare(strict_types=1);

namespace App\Http\Requests\Binance;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTickerPriceRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/ticker/price';
    }
}
