<?php

namespace App\Support\UserAction\Actions;

class ProfileChangeNicknameAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_change_nickname')->for($this->user);
    }
}
