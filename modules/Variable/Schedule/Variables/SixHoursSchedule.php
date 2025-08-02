<?php

declare(strict_types=1);

namespace Modules\Variable\Schedule\Variables;

use App\Http\Connectors\BinanceConnector;
use App\Http\Requests\Binance\GetTickerPriceRequest;

class SixHoursSchedule extends BaseSchedule
{
    /**
     * update all_users key
     */
    protected function matic_coin(): void
    {
        $connector = new BinanceConnector;
        $request = new GetTickerPriceRequest;

        $request->query()->add('symbol', 'MATICUSDT');

        $response = $connector->send($request);

        $data = $response->json();

        $this->value = $data['price'];
        $this->update();
    }
}
