<?php

namespace App\Support\UserAction\Actions;

use Modules\User\Models\User;

class PostViewAction extends BaseAction
{
    public function handle(): void
    {
        if ($this->user instanceof User) {
            $this->key('posts.active_views')->for($this->user);
        }
    }
}
