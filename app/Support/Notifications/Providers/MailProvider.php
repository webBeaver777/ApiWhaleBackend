<?php

namespace App\Support\Notifications\Providers;

use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailProvider extends BaseProvider
{
    public function fire($alias, $notification, $user): void
    {
        try {
            if ($user->update_email) {
                Mail::to($user)
                    ->send(
                        new NotificationMail(
                            $notification['title'],
                            sprintf($notification['description'], $user->name),
                            $user->email
                        )
                    );
            }
        } catch (\Exception $exception) {
            Log::info($exception->getMessage());
        }
    }
}
