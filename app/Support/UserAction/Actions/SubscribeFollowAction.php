<?php

namespace App\Support\UserAction\Actions;

class SubscribeFollowAction extends BaseAction
{
    public function handle()
    {
        $this->key('subscribes.active_follows')->for($this->user);
        $this->key('subscribes.passive_follows')->for($this->entity);
    }
}
