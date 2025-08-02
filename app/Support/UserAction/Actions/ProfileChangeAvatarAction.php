<?php

namespace App\Support\UserAction\Actions;

class ProfileChangeAvatarAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_change_avatar')->for($this->user);
    }
}
