<?php

namespace App\Support\UserAction\Actions;

class PostCommentAnswerAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('posts.active_answers')->for($this->entity->user);
    }
}
