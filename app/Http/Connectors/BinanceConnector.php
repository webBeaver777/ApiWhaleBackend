<?php

declare(strict_types=1);

namespace App\Http\Connectors;

use Saloon\Http\Connector;

class BinanceConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return 'https://api.binance.com/api/v3';
    }
}
