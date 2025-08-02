<?php

namespace App\Support\UserAction\Actions;

class PublicationCommentAction extends BaseAction
{
    public function handle(): void
    {
        $this->key('publications.passive_comments')->for($this->entity->publication->creator);
    }
}
