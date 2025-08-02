<?php

namespace App\Support\UserAction;

use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;

class GetUserActions
{
    public function __construct(
        private readonly User $user,
    ) {
        $this->client = DB::connection('mongodb');
    }

    public function get()
    {
        return $this->client->collection('actions')
            ->where('user_id', $this->user->id)->first();
    }
}
