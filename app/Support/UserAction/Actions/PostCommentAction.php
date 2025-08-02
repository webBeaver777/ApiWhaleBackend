<?php

namespace App\Support\UserAction\Actions;

class PostCommentAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('posts.active_comments')->for($this->entity->author);
    }
}
