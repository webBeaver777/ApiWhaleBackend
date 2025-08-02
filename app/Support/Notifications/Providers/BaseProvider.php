<?php

namespace App\Support\Notifications\Providers;

use Modules\NotificationUsers\Models\NotificationUser;
use Modules\User\Models\User;

class BaseProvider
{
    public function __construct(
        private $alias,
        private $provider,
        private $notification,
        private $user,
        private $data
    ) {}

    public function __invoke()
    {
        if ($this->canSend()) {
            $this->fire(
                $this->alias,
                $this->notification,
                $this->user,
                $this->data
            );
        }

        //        if (
        //            $this->canSend($this->provider, $this->user->id, $this->notification['id'])
        //            && (
        //                $this->provider === 'mail'
        //                && $this->canSendByMail($this->user->id)
        //            )
        //        ) {
        //            $this->fire(
        //                $this->notification,
        //                $this->user,
        //                $this->data
        //            );
        //        }
    }

    private function canSend(): bool
    {
        $notificationUser = NotificationUser::query()
            ->whereJsonContains('blocked', $this->notification['id'])
            ->where('user_id', $this->user->id)
            ->where('provider', $this->provider)
            ->first();

        if ($notificationUser instanceof NotificationUser) {
            return false;
        }

        return true;
    }

    public function canSendByMail($user_id)
    {
        $user = User::where('id', $user_id)->first();

        return (bool) ($user->update_email);
    }
}
