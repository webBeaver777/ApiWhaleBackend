<?php

namespace App\Support\UserAction\Actions;

class ProfileChangeSocialAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_change_social')->for($this->user);
    }
}
