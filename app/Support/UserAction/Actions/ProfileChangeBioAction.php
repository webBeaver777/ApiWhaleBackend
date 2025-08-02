<?php

namespace App\Support\UserAction\Actions;

class ProfileChangeBioAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_change_bio')->for($this->user);
    }
}
