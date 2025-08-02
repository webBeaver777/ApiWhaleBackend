<?php

namespace App\Support\UserAction\Actions;

class PostLikeAction extends BaseAction
{
    public function handle(): void
    {
        if (! $this->user->is($this->entity->creator)) {
            $this->key('posts.active_likes')->for($this->user);
        }
    }
}
