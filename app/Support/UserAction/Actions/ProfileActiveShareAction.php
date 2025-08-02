<?php

namespace App\Support\UserAction\Actions;

class ProfileActiveShareAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.active_share')->for($this->user);
    }
}
