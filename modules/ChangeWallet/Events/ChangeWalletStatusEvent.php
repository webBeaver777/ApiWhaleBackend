<?php

namespace Modules\ChangeWallet\Events;

use Modules\Subscribe\Events\BaseEvent;

class ChangeWalletStatusEvent extends BaseEvent
{
    public string $type = 'api';

    public string $alias = 'change-wallet-status';

    public array $title = [];

    public array $content = [];
}
