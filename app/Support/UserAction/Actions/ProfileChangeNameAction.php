<?php

namespace App\Support\UserAction\Actions;

class ProfileChangeNameAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_change_name')->for($this->user);
    }
}
