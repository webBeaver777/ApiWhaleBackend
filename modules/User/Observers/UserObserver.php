<?php

declare(strict_types=1);

namespace Modules\User\Observers;

use App\Facades\UserAction;
use Modules\Subscribe\Events\FollowerUpdateAvatarEvent;
use Modules\Subscribe\Events\FollowerUpdateBioEvent;
use Modules\Subscribe\Events\FollowerUpdateNicknameEvent;
use Modules\Subscribe\Events\FollowerUpdateSocialEvent;
use Modules\User\Models\User;

class UserObserver
{
    public function updated(User $user): void
    {
        if ($user->isDirty('social_links')) {

            UserAction::make('profile.change_social')
                ->user($user)
                ->execute();

            event(new FollowerUpdateSocialEvent([
                'emit' => $user,
                'listeners' => 'followers',
            ]));

        }

        if ($user->isDirty('nickname')) {

            UserAction::make('profile.change_nickname')
                ->user($user)
                ->execute();

            event(new FollowerUpdateNicknameEvent([
                'emit' => $user,
                'listeners' => 'followers',
            ]));

        }

        if ($user->isDirty('bio')) {

            UserAction::make('profile.change_bio')
                ->user($user)
                ->execute();

            event(new FollowerUpdateBioEvent([
                'emit' => $user,
                'listeners' => 'followers',
            ]));

        }

        if ($user->isDirty('avatar')) {

            UserAction::make('profile.change_avatar')
                ->user($user)
                ->execute();

            event(new FollowerUpdateAvatarEvent([
                'emit' => $user,
                'listeners' => 'followers',
            ]));

        }

    }
}
