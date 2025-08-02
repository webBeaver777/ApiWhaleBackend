<?php

namespace App\Support\UserAction\Actions;

class ProfilePassiveViewsAction extends BaseAction
{
    public function handle()
    {
        $this->key('profile.passive_views')->for($this->user);
    }
}
