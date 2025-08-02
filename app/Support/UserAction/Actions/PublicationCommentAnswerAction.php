<?php

namespace App\Support\UserAction\Actions;

class PublicationCommentAnswerAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('publications.passive_comment_answers')->for($this->entity->publicationComment->user);
    }
}
