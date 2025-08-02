<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Cache;

class UserLogged
{
    private int $ttl = 900;

    public function handle($event)
    {
        $key = sprintf('last-seen.user_%s', $event->user->id);

        $lastSeenCache = Cache::get($key);

        if (empty($lastSeenCache)) {
            $lastSeenCache = $this->updateLastSeen($event->user);
            Cache::put($key, $lastSeenCache, $this->ttl);
        }
    }

    private function updateLastSeen($user)
    {
        $user->last_seen_at = now();
        $user->save();

        return $user->last_seen_at;
    }
}
