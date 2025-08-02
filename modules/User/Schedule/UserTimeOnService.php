<?php

namespace Modules\User\Schedule;

use Modules\User\Jobs\UserTimeOnServiceJob;
use Modules\User\Models\User;

class UserTimeOnService
{
    public function __invoke(): void
    {
        $records = User::all();

        $chunkSize = 100;

        $records->chunk($chunkSize)->each(function ($chunk) {
            UserTimeOnServiceJob::dispatch($chunk);
        });
    }
}
