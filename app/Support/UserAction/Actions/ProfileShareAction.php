<?php

namespace App\Support\UserAction\Actions;

class ProfileShareAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_share')->for($this->user);
    }
}
