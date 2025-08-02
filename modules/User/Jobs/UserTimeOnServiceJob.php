<?php

namespace Modules\User\Jobs;

use App\Helpers\UserActionHelper;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UserTimeOnServiceJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private $users
    ) {}

    public function handle(): void
    {
        foreach ($this->users as $user) {
            $countMonth = $this->chechCountMonth($user->created_at);
            UserActionHelper::handleLevel($user, 'global.life', $countMonth);
        }
    }

    public function chechCountMonth($createdAt): ?int
    {
        $now = Carbon::now();
        $someDate = Carbon::parse($createdAt);

        return $now->diffInMonths($someDate);
    }
}
