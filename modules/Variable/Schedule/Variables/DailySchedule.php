<?php

declare(strict_types=1);

namespace Modules\Variable\Schedule\Variables;

use App\Models\User;

class DailySchedule extends BaseSchedule
{
    /**
     * update all_users key
     */
    protected function all_users(): void
    {
        $this->value = User::count();
        $this->update();
    }
}
